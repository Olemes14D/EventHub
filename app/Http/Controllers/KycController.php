<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Models\KycSubmission;
use App\Models\User;
use Carbon\Carbon;

class KycController extends Controller
{
    /**
     * Afficher le formulaire KYC
     */
    public function index()
    {
        $user = Auth::user();

        // Si l'utilisateur a déjà soumis une demande en attente
        if ($user->kyc_status === 'pending') {
            return view('kyc.pending');
        }

        // Si l'utilisateur est déjà approuvé
        if ($user->kyc_status === 'approved') {
            return view('kyc.approved');
        }

        return view('kyc.form');
    }

    /**
     * Soumettre la demande KYC
     */
    public function submit(Request $request)
    {
        try {
            DB::beginTransaction();

            $user = Auth::user();

            // Vérifier si l'utilisateur peut soumettre une demande
            if ($user->kyc_status === 'pending') {
                return response()->json([
                    'success' => false,
                    'message' => 'Vous avez déjà une demande en attente de traitement.'
                ], 400);
            }

            if ($user->kyc_status === 'approved') {
                return response()->json([
                    'success' => false,
                    'message' => 'Votre compte est déjà vérifié.'
                ], 400);
            }

            // Validation des données
            $validator = $this->validateKycData($request);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'errors' => $validator->errors()
                ], 422);
            }

            // Traitement des fichiers uploadés
            $uploadedFiles = $this->handleFileUploads($request);

            // Créer la soumission KYC
            $kycSubmission = KycSubmission::create([
                'user_id' => $user->id,
                'type' => $request->type,
                'first_name' => $request->first_name,
                'last_name' => $request->last_name,
                'date_of_birth' => $request->date_of_birth,
                'nationality' => $request->nationality,
                'phone' => $request->phone,
                'address' => $request->address,
                'business_name' => $request->business_name,
                'business_registration_number' => $request->business_registration_number,
                'business_type' => $request->business_type,
                'business_address' => $request->business_address,
                'identity_document_type' => $request->identity_document_type,
                'identity_document_number' => $request->identity_document_number,
                'documents' => json_encode($uploadedFiles),
                'status' => 'pending',
                'submitted_at' => now(),
            ]);

            // Mettre à jour le statut de l'utilisateur
            $user->update([
                'kyc_status' => 'pending',
                'first_name' => $request->first_name,
                'last_name' => $request->last_name,
                'phone' => $request->phone,
                'address' => $request->address,
                'nationality' => $request->nationality,
            ]);

            DB::commit();

            // Envoyer notification email (optionnel)
            // $this->sendKycSubmissionNotification($user, $kycSubmission);

            return response()->json([
                'success' => true,
                'message' => 'Votre demande KYC a été soumise avec succès.'
            ]);

        } catch (\Exception $e) {
            DB::rollBack();

            // Supprimer les fichiers uploadés en cas d'erreur
            if (isset($uploadedFiles)) {
                $this->cleanupUploadedFiles($uploadedFiles);
            }

            Log::error('Erreur soumission KYC', [
                'user_id' => Auth::id(),
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Une erreur est survenue lors de la soumission. Veuillez réessayer.'
            ], 500);
        }
    }

    /**
     * Valider les données KYC
     */
    private function validateKycData(Request $request)
    {
        $rules = [
            'type' => 'required|in:individual,business',
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'date_of_birth' => 'required|date|before:-18 years',
            'nationality' => 'required|string|max:2',
            'phone' => 'required|string|max:20',
            'address' => 'required|string|max:500',
            'identity_document_type' => 'required|in:passport,national_id,driving_license',
            'identity_document_number' => 'required|string|max:50',
            'identity_front' => 'required|file|mimes:jpeg,jpg,png,pdf|max:5120',
            'proof_of_address' => 'required|file|mimes:jpeg,jpg,png,pdf|max:5120',
            'selfie' => 'required|file|mimes:jpeg,jpg,png|max:5120',
            'terms_accepted' => 'required|accepted',
        ];

        $messages = [
            'type.required' => 'Le type de compte est requis.',
            'type.in' => 'Le type de compte doit être "individual" ou "business".',
            'first_name.required' => 'Le prénom est requis.',
            'last_name.required' => 'Le nom est requis.',
            'date_of_birth.required' => 'La date de naissance est requise.',
            'date_of_birth.before' => 'Vous devez avoir au moins 18 ans.',
            'nationality.required' => 'La nationalité est requise.',
            'phone.required' => 'Le téléphone est requis.',
            'address.required' => 'L\'adresse est requise.',
            'identity_document_type.required' => 'Le type de document est requis.',
            'identity_document_number.required' => 'Le numéro de document est requis.',
            'identity_front.required' => 'Le recto du document est requis.',
            'identity_front.mimes' => 'Le recto doit être un fichier JPEG, JPG, PNG ou PDF.',
            'identity_front.max' => 'Le recto ne doit pas dépasser 5MB.',
            'proof_of_address.required' => 'Le justificatif de domicile est requis.',
            'proof_of_address.mimes' => 'Le justificatif doit être un fichier JPEG, JPG, PNG ou PDF.',
            'proof_of_address.max' => 'Le justificatif ne doit pas dépasser 5MB.',
            'selfie.required' => 'Le selfie est requis.',
            'selfie.mimes' => 'Le selfie doit être un fichier JPEG, JPG ou PNG.',
            'selfie.max' => 'Le selfie ne doit pas dépasser 5MB.',
            'terms_accepted.required' => 'Vous devez accepter les conditions d\'utilisation.',
        ];

        // Ajouter les règles business si nécessaire
        if ($request->type === 'business') {
            $rules = array_merge($rules, [
                'business_name' => 'required|string|max:255',
                'business_registration_number' => 'required|string|max:50',
                'business_type' => 'required|string|max:100',
                'business_address' => 'required|string|max:500',
                'business_document' => 'required|file|mimes:jpeg,jpg,png,pdf|max:5120',
            ]);

            $messages = array_merge($messages, [
                'business_name.required' => 'Le nom de l\'entreprise est requis.',
                'business_registration_number.required' => 'Le numéro SIRET/RCS est requis.',
                'business_type.required' => 'Le type d\'entreprise est requis.',
                'business_address.required' => 'L\'adresse de l\'entreprise est requise.',
                'business_document.required' => 'Le document entreprise est requis.',
                'business_document.mimes' => 'Le document entreprise doit être un fichier JPEG, JPG, PNG ou PDF.',
                'business_document.max' => 'Le document entreprise ne doit pas dépasser 5MB.',
            ]);
        }

        return Validator::make($request->all(), $rules, $messages);
    }

    /**
     * Gérer l'upload des fichiers
     */
    private function handleFileUploads(Request $request)
    {
        $uploadedFiles = [];
        $userId = Auth::id();
        $timestamp = now()->format('Y-m-d_H-i-s');

        $fileFields = [
            'identity_front' => 'identity_front',
            'identity_back' => 'identity_back',
            'proof_of_address' => 'proof_of_address',
            'selfie' => 'selfie',
        ];

        if ($request->type === 'business') {
            $fileFields['business_document'] = 'business_document';
        }

        foreach ($fileFields as $field => $storeName) {
            if ($request->hasFile($field)) {
                $file = $request->file($field);
                $extension = $file->getClientOriginalExtension();
                $filename = "kyc_{$userId}_{$timestamp}_{$storeName}.{$extension}";

                $path = $file->storeAs('kyc-documents', $filename, 'private');

                $uploadedFiles[$field] = [
                    'original_name' => $file->getClientOriginalName(),
                    'filename' => $filename,
                    'path' => $path,
                    'size' => $file->getSize(),
                    'mime_type' => $file->getMimeType(),
                ];
            }
        }

        return $uploadedFiles;
    }

    /**
     * Nettoyer les fichiers uploadés en cas d'erreur
     */
    private function cleanupUploadedFiles($uploadedFiles)
    {
        foreach ($uploadedFiles as $file) {
            if (isset($file['path']) && Storage::disk('private')->exists($file['path'])) {
                Storage::disk('private')->delete($file['path']);
            }
        }
    }

    /**
     * Voir le statut KYC (Admin)
     */
    public function adminIndex()
    {
        $submissions = KycSubmission::with('user')
            ->orderBy('submitted_at', 'desc')
            ->paginate(20);

        return view('admin.kyc.index', compact('submissions'));
    }

    /**
     * Voir les détails d'une soumission (Admin)
     */
    public function adminShow($id)
    {
        $submission = KycSubmission::with('user')->findOrFail($id);

        return view('admin.kyc.show', compact('submission'));
    }

    /**
     * Approuver une demande KYC (Admin)
     */
    public function approve(Request $request, $id)
    {
        try {
            DB::beginTransaction();

            $submission = KycSubmission::findOrFail($id);
            $user = $submission->user;

            $submission->update([
                'status' => 'approved',
                'reviewed_by' => Auth::id(),
                'reviewed_at' => now(),
                'admin_notes' => $request->admin_notes,
            ]);

            $user->update([
                'kyc_status' => 'approved',
                'kyc_approved_at' => now(),
            ]);

            DB::commit();

            // Envoyer notification email à l'utilisateur
            // $this->sendKycApprovalNotification($user);

            return response()->json([
                'success' => true,
                'message' => 'Demande KYC approuvée avec succès.'
            ]);

        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Erreur approbation KYC', [
                'submission_id' => $id,
                'admin_id' => Auth::id(),
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Une erreur est survenue.'
            ], 500);
        }
    }

    /**
     * Rejeter une demande KYC (Admin)
     */
    public function reject(Request $request, $id)
    {
        $request->validate([
            'rejection_reason' => 'required|string|max:1000',
        ]);

        try {
            DB::beginTransaction();

            $submission = KycSubmission::findOrFail($id);
            $user = $submission->user;

            $submission->update([
                'status' => 'rejected',
                'reviewed_by' => Auth::id(),
                'reviewed_at' => now(),
                'rejection_reason' => $request->rejection_reason,
                'admin_notes' => $request->admin_notes,
            ]);

            $user->update([
                'kyc_status' => 'rejected'
            ]);

            DB::commit();

            // Envoyer notification email à l'utilisateur
            // $this->sendKycRejectionNotification($user, $request->rejection_reason);

            return response()->json([
                'success' => true,
                'message' => 'Demande KYC rejetée.'
            ]);

        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Erreur rejet KYC', [
                'submission_id' => $id,
                'admin_id' => Auth::id(),
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Une erreur est survenue.'
            ], 500);
        }
    }

    /**
     * Télécharger un document KYC (Admin)
     */
    public function downloadDocument($id, $document)
    {
        $submission = KycSubmission::findOrFail($id);
        $documents = json_decode($submission->documents, true);

        if (!isset($documents[$document])) {
            abort(404, 'Document non trouvé');
        }

        $filePath = $documents[$document]['path'];

        
        if (!Storage::disk('private')->exists($filePath)) {
            abort(404, 'Fichier non trouvé');
        }

        return Storage::disk('private')->download(
            $filePath,
            $documents[$document]['original_name']
        );
    }

    /**
     * Obtenir les statistiques KYC (Admin)
     */
    public function getStats()
    {
        $stats = [
            'total' => KycSubmission::count(),
            'pending' => KycSubmission::where('status', 'pending')->count(),
            'approved' => KycSubmission::where('status', 'approved')->count(),
            'rejected' => KycSubmission::where('status', 'rejected')->count(),
            'this_month' => KycSubmission::whereMonth('submitted_at', now()->month)->count(),
        ];

        return response()->json($stats);
    }

    /**
     * Supprimer une soumission KYC et ses fichiers (Admin)
     */
    public function destroy($id)
    {
        try {
            DB::beginTransaction();

            $submission = KycSubmission::findOrFail($id);

            // Supprimer les fichiers
            $documents = json_decode($submission->documents, true);
            if ($documents) {
                $this->cleanupUploadedFiles($documents);
            }

            // Supprimer la soumission
            $submission->delete();

            // Réinitialiser le statut utilisateur si nécessaire
            $user = User::find($submission->user_id);
            if ($user && $user->kyc_status !== 'approved') {
                $user->update(['kyc_status' => 'not_submitted']);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Soumission supprimée avec succès.'
            ]);

        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Erreur suppression KYC', [
                'submission_id' => $id,
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Une erreur est survenue.'
            ], 500);
        }
    }
}
