<?php

namespace App\Services\Api\Contact;

use App\Helpers\Helper;
use App\Models\Contact;
use Exception;
use Illuminate\Http\UploadedFile;

class ContactService {
    /**
     * Store a new contact.
     *
     * @param array $data
     * @return Contact
     * @throws Exception
     */
    public function storeContact(array $data): Contact {
        try {
            if (!empty($data['avatar']) && $data['avatar'] instanceof UploadedFile) {
                $data['avatar'] = Helper::fileUpload($data['avatar'], 'avatars', $data['name']);
            }

            return Contact::create($data);
        } catch (Exception $e) {
            // throw new Exception('Contact creation failed: ' . $e->getMessage(), $e->getCode(), $e);
            throw new Exception('Contact aanmaken mislukt: ' . $e->getMessage(), $e->getCode(), $e);
        }
    }

    /**
     * Update an existing contact record.
     *
     * @param Contact $contact
     * @param array $data
     * @return Contact
     * @throws Exception
     */
    public function updateContact(Contact $contact, array $data): Contact {
        try {
            if (!empty($data['avatar']) && $data['avatar'] instanceof UploadedFile) {
                $avatarPath = $contact->getRawOriginal('avatar');

                if (!empty($avatarPath)) {
                    Helper::fileDelete(public_path($avatarPath));
                }
                $data['avatar'] = Helper::fileUpload($data['avatar'], 'avatars', $contact->name);
            }
            $contact->update($data);
            return $contact;
        } catch (Exception) {
            // throw new Exception('Contact update failed.');
            throw new Exception('Contactupdate mislukt.');
        }
    }

    /**
     * Delete a contact record and remove its avatar if it exists.
     *
     * @param Contact $contact
     * @return bool
     * @throws Exception
     */
    public function deleteContact(Contact $contact): bool {
        try {
            $avatarPath = $contact->getRawOriginal('avatar');

            if (!empty($avatarPath)) {
                Helper::fileDelete(public_path($avatarPath));
            }

            return $contact->forceDelete();
        } catch (Exception) {
            // throw new Exception('Contact deletion failed.');
            throw new Exception('Contact verwijderen mislukt.');
        }
    }
}
