<?php

namespace App\Http\Controllers\Api\Profile;

use App\Helpers\Helper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Profile\UpdateProfileRequest;
use App\Http\Resources\Api\Profile\ProfileResource;
use App\Http\Resources\Api\Profile\UserResource;
use App\Models\User;
use App\Services\Api\Profile\UpdateProfileService;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Tymon\JWTAuth\Facades\JWTAuth;

class ProfileController extends Controller {
    public function __construct(protected UpdateProfileService $updateProfileService) {}

    /**
     * Display the logged in user's profile.
     *
     * @return JsonResponse
     */
    public function index(): JsonResponse {
        try {
            $user = auth()->user();
            if (!$user) {
                // return Helper::jsonResponse(false, 'User not authenticated.', 401);
                return Helper::jsonResponse(false, 'Gebruiker niet geauthenticeerd.', 401);
            }

            // return Helper::jsonResponse(true, 'User profile retrieved successfully.', 200, new ProfileResource($user));
            return Helper::jsonResponse(true, 'Gebruikersprofiel succesvol opgehaald.', 200, new ProfileResource($user));
        } catch (Exception $e) {
            // return Helper::jsonResponse(false, 'An error occurred', 500, [
            //     'error' => $e->getMessage(),
            // ]);
            return Helper::jsonResponse(false, 'Er is een fout opgetreden', 500, [
                'error' => $e->getMessage(),
            ]);
        }
    }

    /**
     * Update the logged in user's profile.
     *
     * @param UpdateProfileRequest $request
     * @return JsonResponse
     */
    public function update(UpdateProfileRequest $request): JsonResponse {
        $user = auth()->user();
        if (!$user) {
            // return Helper::jsonResponse(false, 'User not authenticated.', 401);
            return Helper::jsonResponse(false, 'Gebruiker niet geauthenticeerd.', 401);
        }

        try {
            $resource = $this->updateProfileService->handle($request, $user);

            // return Helper::jsonResponse(true, 'User profile updated successfully.', 200, $resource);
            return Helper::jsonResponse(true, 'Gebruikersprofiel succesvol bijgewerkt.', 200, $resource);
        } catch (Exception $e) {
            // return Helper::jsonResponse(false, 'Profile update failed.', 500, ['error' => $e->getMessage()]);
            return Helper::jsonResponse(false, 'Profielupdate mislukt.', 500, ['error' => $e->getMessage()]);
        }
    }

    /**
     * Add or update the user's address.
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function addAddress(Request $request): JsonResponse {
        try {
            $request->validate([
                'address' => 'required|string|max:500',
            ]);

            $user = auth()->user();
            $user->update(['address' => $request->input('address')]);

            // return Helper::jsonResponse(true, 'Address updated successfully.', 200);
            return Helper::jsonResponse(true, 'Adres succesvol bijgewerkt.', 200);
        } catch (Exception $e) {
            // return Helper::jsonResponse(false, 'An error occurred', 500, [
            //     'error' => $e->getMessage(),
            // ]);
            return Helper::jsonResponse(false, 'Er is een fout opgetreden', 500, [
                'error' => $e->getMessage(),
            ]);
        }
    }

    /**
     * Delete the logged in user's account.
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function destroy(Request $request): JsonResponse {
        try {
            $user = $request->user();

            // Remove their Firebase tokens
            if (method_exists($user, 'firebaseTokens')) {
                $user->firebaseTokens()->delete();
            }

            // Soft-delete all their contacts as well
            if (method_exists($user, 'contacts')) {
                $user->contacts()->delete();
            }

            // Soft-delete the user
            $user->delete();

            // return Helper::jsonResponse(true, 'Your account and associated contacts have been deleted successfully.', 200);
            return Helper::jsonResponse(true, 'Uw account en de bijbehorende contactpersonen zijn succesvol verwijderd.', 200);
        } catch (Exception $e) {
            // return Helper::jsonResponse(false, 'An error occurred while deleting your account.', 500, ['error' => $e->getMessage()]);
            return Helper::jsonResponse(false, 'Er is een fout opgetreden bij het verwijderen van uw account.', 500, ['error' => $e->getMessage()]);
        }
    }

    /**
     * Restore a soft-deleted user account.
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function restore(Request $request): JsonResponse {
        try {
            $data = $request->validate([
                'email'    => 'required|email',
                'password' => 'required|string',
            ]);

            // Fetch even trashed
            $user = User::withTrashed()->where('email', $data['email'])->first();
            if (!$user || !$user->trashed()) {
                // return Helper::jsonResponse(false, 'No deleted account found for that email.', 404);
                return Helper::jsonResponse(false, 'Er is geen verwijderd account gevonden voor dat e-mailadres.', 404);
            }

            // Check password
            if (!Hash::check($data['password'], $user->getAuthPassword())) {
                throw ValidationException::withMessages([
                    'password' => ['Invalid credentials.'],
                ]);
            }

            // Check restore window
            if ($user->deleted_at->lt(Carbon::now()->subDays(30))) {
                // return Helper::jsonResponse(false, 'Restore window expired (30 days). Please register again.', 410);
                return Helper::jsonResponse(false, 'Herstelperiode verlopen (30 dagen). Registreer opnieuw.', 410);
            }

            // Restore the user
            $user->restore();

            // Restore their contacts & firebase tokens
            if (method_exists($user, 'contacts')) {
                $user->contacts()->withTrashed()->restore();
            }
            if (method_exists($user, 'firebaseTokens')) {
                $user->firebaseTokens()->withTrashed()->restore();
            }

            // Issue new JWT
            $token = JWTAuth::fromUser($user);

            return response()->json([
                'status'     => true,
                // 'message'    => 'Account and associated data restored successfully.',
                'message'    => 'Account en bijbehorende gegevens zijn succesvol hersteld.',
                'code'       => 200,
                'token_type' => 'bearer',
                'token'      => $token,
                'data'       => new UserResource($user),
            ]);

        } catch (Exception $e) {
            // return Helper::jsonResponse(false, 'An error occurred while restoring your account.', 500, ['error' => $e->getMessage()]);
            return Helper::jsonResponse(false, 'Er is een fout opgetreden bij het herstellen van uw account.', 500, ['error' => $e->getMessage()]);
        }
    }
}
