<?php

namespace App\Http\Controllers\Api\Contact;

use App\Helpers\Helper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Contact\StoreContactRequest;
use App\Http\Requests\Api\Contact\UpdateContactRequest;
use App\Http\Resources\Api\Contact\ContactResource;
use App\Models\Contact;
use App\Services\Api\Contact\ContactService;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ContactController extends Controller {
    protected ContactService $contactService;

    public function __construct(ContactService $contactService) {
        $this->contactService = $contactService;
    }

    /**
     * Display a listing of the contacts for the logged in user.
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function index(Request $request): JsonResponse {
        try {
            $contacts = Contact::where('user_id', $request->user()->id)->get();

            // return Helper::jsonResponse(true, 'Contacts retrieved successfully.', 200, ContactResource::collection($contacts));
            return Helper::jsonResponse(true, 'Contacten succesvol opgehaald.', 200, ContactResource::collection($contacts));
        } catch (Exception $e) {
            // return Helper::jsonResponse(false, 'An error occurred while retrieving contacts.', 500, ['error' => $e->getMessage()]);
            return Helper::jsonResponse(false, 'Er is een fout opgetreden bij het ophalen van de contacten.', 500, ['error' => $e->getMessage()]);
        }
    }

    /**
     * Display a specific contact by ID.
     *
     * @param Contact $contact
     * @return JsonResponse
     */
    public function show(Contact $contact): JsonResponse {
        try {
            // return Helper::jsonResponse(true, 'Contact retrieved successfully.', 200, new ContactResource($contact));
            return Helper::jsonResponse(true, 'Contact succesvol opgehaald.', 200, new ContactResource($contact));
        } catch (Exception $e) {
            // return Helper::jsonResponse(false, 'Failed to retrieve contact.', 500, ['error' => $e->getMessage()]);
            return Helper::jsonResponse(false, 'Het is niet gelukt om het contact op te halen.', 500, ['error' => $e->getMessage()]);
        }
    }

    /**
     * Store a newly created contact.
     *
     * @param StoreContactRequest $request
     * @return JsonResponse
     */
    public function store(StoreContactRequest $request): JsonResponse {
        try {
            $validatedData            = $request->validated();
            $validatedData['user_id'] = $request->user()->id;

            $newContact = $this->contactService->storeContact($validatedData);

            // return Helper::jsonResponse(true, 'Contact created successfully.', 201, new ContactResource($newContact));
            return Helper::jsonResponse(true, 'Contact succesvol aangemaakt.', 201, new ContactResource($newContact));
        } catch (Exception $e) {
            // return Helper::jsonResponse(false, 'Failed to create contact.', 500, ['error' => $e->getMessage()]);
            return Helper::jsonResponse(false, 'Het is niet gelukt om een ​​contactpersoon aan te maken.', 500, ['error' => $e->getMessage()]);
        }
    }

    /**
     * Update the specified contact for the logged-in user.
     *
     * @param UpdateContactRequest $request
     * @param Contact $contact
     * @return JsonResponse
     */
    public function update(UpdateContactRequest $request, Contact $contact): JsonResponse {
        $user = $request->user();

        if ($contact->user_id !== $user->id) {
            // return Helper::jsonResponse(false, 'Unauthorized to update this contact.', 403);
            return Helper::jsonResponse(false, 'Het is niet toegestaan ​​om dit contact bij te werken.', 403);
        }

        try {
            $validatedData  = $request->validated();
            $updatedContact = $this->contactService->updateContact($contact, $validatedData);

            // return Helper::jsonResponse(true, 'Contact updated successfully.', 200, new ContactResource($updatedContact));
            return Helper::jsonResponse(true, 'Contact succesvol bijgewerkt.', 200, new ContactResource($updatedContact));
        } catch (Exception $e) {
            // return Helper::jsonResponse(false, 'Failed to update contact.', 500, ['error' => $e->getMessage()]);
            return Helper::jsonResponse(false, 'Het is niet gelukt om de contactpersoon bij te werken.', 500, ['error' => $e->getMessage()]);
        }
    }

    /**
     * Remove the specified contact for the logged-in user.
     *
     * @param Request $request
     * @param Contact $contact
     * @return JsonResponse
     */
    public function destroy(Request $request, Contact $contact): JsonResponse {
        $user = $request->user();

        if ($contact->user_id !== $user->id) {
            // return Helper::jsonResponse(false, 'Unauthorized to delete this contact.', 403);
            return Helper::jsonResponse(false, 'Het verwijderen van dit contact is niet geautoriseerd.', 403);
        }

        try {
            $this->contactService->deleteContact($contact);
            // return Helper::jsonResponse(true, 'Contact deleted successfully.', 200);
            return Helper::jsonResponse(true, 'Contact succesvol verwijderd.', 200);
        } catch (Exception $e) {
            // return Helper::jsonResponse(false, 'Failed to delete contact.', 500, ['error' => $e->getMessage()]);
            return Helper::jsonResponse(false, 'Het verwijderen van het contact is mislukt.', 500, ['error' => $e->getMessage()]);
        }
    }
}
