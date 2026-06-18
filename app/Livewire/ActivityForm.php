<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Activity;
use App\Models\Category;
use App\Services\PointsService;
use App\Models\ActivityConfirmation;
use Carbon\Carbon;

class ActivityForm extends Component
{
    // STATE
    public $currentStep = 1;
    public $isEditMode = false;
    public $activityId = null;
    
    public $category_id = null;
    public $title = '';
    public $selectedDate;
    public $startHour = '18';
    public $startMinute = '00';
    public $endHour = '20';
    public $endMinute = '00';
    public $location = '';
    public $latitude = null;
    public $longitude = null;
    public $maxParticipants = 10;
    public $description = '';

    // VALIDATION RULES
    protected $rules = [
        'category_id' => 'required',
        'title' => 'required|string|min:3',
        'location' => 'required',
        'latitude' => 'nullable|numeric',
        'longitude' => 'nullable|numeric',
        'maxParticipants' => 'required|integer|min:2|max:500',
        'description' => 'required|min:10',
    ];

    public function mount($activity = null)
    {
        $this->selectedDate = now()->format('Y-m-d');

        if ($activity && $activity->exists) {
            $this->isEditMode = true;
            $this->activityId = $activity->id;
            $this->category_id = $activity->category_id;
            $this->title = $activity->title;
            $this->maxParticipants = $activity->max_participants;
            $this->description = $activity->description;
            $this->location = $activity->location;
            $this->latitude = $activity->latitude;
            $this->longitude = $activity->longitude;

            if ($activity->starts_at) {
                $this->selectedDate = $activity->starts_at->format('Y-m-d');
                $this->startHour = $activity->starts_at->format('H');
                $this->startMinute = $activity->starts_at->format('i');
            }
            if ($activity->ends_at) {
                $this->endHour = $activity->ends_at->format('H');
                $this->endMinute = $activity->ends_at->format('i');
            }
        }
    }

    public function goToStep($step)
    {
        if ($this->isEditMode) return;

        if ($this->currentStep === 1 && $step > 1) {
            $this->validate([
                'category_id' => 'required',
                'title' => 'required|string|min:3',
            ]);
        }

        if ($this->currentStep === 2 && $step > 2) {
            $startTime = "{$this->startHour}:{$this->startMinute}";
            $endTime = "{$this->endHour}:{$this->endMinute}";
            
            if ($startTime >= $endTime) {
                $this->addError('time_error', 'End time must be after start time.');
                return;
            }
        }

        $this->currentStep = $step;
    }

    public function changeParticipants($amount)
    {
        $newVal = $this->maxParticipants + $amount;
        if ($newVal >= 2 && $newVal <= 500) {
            $this->maxParticipants = $newVal;
        }
    }

    public function save()
    {
        $this->validate();

        $startsAt = Carbon::parse("{$this->selectedDate} {$this->startHour}:{$this->startMinute}");
        $endsAt = Carbon::parse("{$this->selectedDate} {$this->endHour}:{$this->endMinute}");

        $data = [
            'category_id' => $this->category_id,
            'title' => $this->title,
            'location' => $this->location,
            'latitude' => $this->latitude,
            'longitude' => $this->longitude,
            'max_participants' => $this->maxParticipants,
            'description' => $this->description,
            'starts_at' => $startsAt,
            'ends_at' => $endsAt,
        ];

        if ($this->isEditMode) {
            $activity = Activity::findOrFail($this->activityId);
            $activity->update($data);
            
            // Recalculează statusul dacă activitatea era încă în desfășurare/înscrieri
            if (in_array($activity->status, ['pending_participants', 'active'])) {
                $activity->update([
                    'status' => $activity->spotsLeft() === 0 ? 'active' : 'pending_participants'
                ]);
            }
        } else {
            $data['creator_id'] = auth()->id();
            $data['status'] = 'pending_participants';
            
            $activity = Activity::create($data);
            
            // ADAUGĂ CREATORUL CA PARTICIPANT APROBAT
            $activity->participants()->attach(auth()->id(), ['status' => 'approved']);
            
            // CREEAZĂ RÂNDUL DE CONFIRMARE (dar NU ADAUGI PUNCTE DEOCAMDATĂ!)
            ActivityConfirmation::create([
                'activity_id' => $activity->id,
                'user_id' => auth()->id(),
                'confirmation_status' => 'pending',
            ]);
        }

        return redirect()->route('activities.index')->with('success', 'Activity created successfully!');
    }

    public function render()
    {
        return view('livewire.activity-form', [
            'categories' => Category::orderBy('name')->get(),
        ]);
    }
}