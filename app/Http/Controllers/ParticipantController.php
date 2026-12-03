<?php

namespace App\Http\Controllers;

use App\Http\Requests\ParticipantRequest;
use App\Models\Participant;
use App\Support\ParticipantPhoto;
use Illuminate\Http\Request;

class ParticipantController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('q'));

        $participants = Participant::query()
            ->withCount('enrollments')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('participants.index', compact('participants', 'search'));
    }

    public function create()
    {
        return view('participants.create');
    }

    public function store(ParticipantRequest $request)
    {
        $data = $request->safe()->only(['name', 'email', 'phone']);

        if ($request->hasFile('photo')) {
            $data['photo'] = ParticipantPhoto::store($request->file('photo'));
        }

        Participant::create($data);

        return to_route('participants.index')
            ->with('success', 'Participant berhasil ditambahkan.');
    }

    public function edit(Participant $participant)
    {
        return view('participants.edit', compact('participant'));
    }

    public function update(ParticipantRequest $request, Participant $participant)
    {
        $data = $request->safe()->only(['name', 'email', 'phone']);

        if ($request->hasFile('photo')) {
            // Ganti foto: simpan foto baru, lalu hapus file lama.
            $old = $participant->photo;
            $data['photo'] = ParticipantPhoto::store($request->file('photo'));
            $participant->update($data);
            ParticipantPhoto::delete($old);
        } elseif ($request->boolean('remove_photo')) {
            $old = $participant->photo;
            $data['photo'] = null;
            $participant->update($data);
            ParticipantPhoto::delete($old);
        } else {
            $participant->update($data);
        }

        return to_route('participants.index')
            ->with('success', 'Participant berhasil diperbarui.');
    }

    /** Hanya Admin (dijaga middleware role:admin di route). */
    public function destroy(Participant $participant)
    {
        $photo = $participant->photo;
        $participant->delete();
        ParticipantPhoto::delete($photo);

        return to_route('participants.index')
            ->with('success', 'Participant berhasil dihapus.');
    }
}
