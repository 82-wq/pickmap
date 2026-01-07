<?php

namespace Tests\Unit\UserMedia;

use App\Models\UserMedia;
use Tests\TestCase;

class NoteHistoryTest extends TestCase
{

    private function updateRejectNoteColumn(String $message) :array
    {
        $userMedia = UserMedia::first();
        $messgae = $message;
        $oldRejectNote = $userMedia->reject_note;
        $userMedia->update(['reject_note' => $messgae]);
        return ['userMedia' => $userMedia,'oldRejectNote' => $oldRejectNote];
    }

    public function test_note_history_column()
    {
        $message = 'reject 1';
        $data = $this->updateRejectNoteColumn($message);

        $oldRejectNote = $data['oldRejectNote'];
        $userMedia = $data['userMedia'];

        if($oldRejectNote && $oldRejectNote != $message)
        {
             $this->assertNotNull($userMedia->note_history);
        }
        else
        {
            $this->assertNull($userMedia->note_history);
        }
    }

    public function test_note_history_column_asser_has_data()
    {
        $message = 'reject 2';
        $data = $this->updateRejectNoteColumn($message);
        $userMedia = $data['userMedia'];

        $this->assertNotNull($userMedia->note_history);
    }

    public function test_handle_Media_History_method()
    {
        $user = UserMedia::first();
        $input = $user->toArray();
        $input['note_history'] = json_encode($input['note_history']);

        $data = UserMedia::handleMediaHistory($input);

        $this->assertIsObject($data);
    }

    // THIS IS NOT A REAL TEST AND JUST USED FOR REMOVE FAKE DATA
    public function test_forget_note_history()
    {
        UserMedia::query()->first()->updateQuietly(['note_history' => null]);
        $this->assertNull(UserMedia::query()->first()->note_history);
    }
}
