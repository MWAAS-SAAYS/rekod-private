<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\LetterRequest;
use App\Models\Lecturer;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

final class LetterRequestPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any letter requests.
     */
    public function viewAny(User $user): bool
    {
        return true; // Filtering handled in controller
    }

    /**
     * Determine whether the user can view the letter request.
     */
    public function view(User $user, LetterRequest $letterRequest): bool
    {
        // Student can view their own
        if ($user->isStudent() && $letterRequest->student_id === $user->id) {
            return true;
        }

        // University staff can view if in same department or is admin
        if ($user->isUniversity() || $user->isAdmin()) {
            return $this->isInSameDepartment($user, $letterRequest);
        }

        return false;
    }

    /**
     * Determine whether the user can create a draft letter request.
     */
    public function draft(User $user): bool
    {
        return $user->isStudent();
    }

    /**
     * Determine whether the user can submit their draft for HOD review.
     */
    public function submitForHodReview(User $user, LetterRequest $letterRequest): bool
    {
        return $user->isStudent()
            && $letterRequest->student_id === $user->id
            && $letterRequest->status === 'draft';
    }

    /**
     * Determine whether the user can perform HOD review.
     */
    public function hodReview(User $user, LetterRequest $letterRequest): bool
    {
        // Must be university staff (HOD role or similar)
        if (!($user->isUniversity() || $user->isAdmin())) {
            return false;
        }

        // Must be in the same department as the student's program or template's department
        if (!$this->isInSameDepartment($user, $letterRequest)) {
            return false;
        }

        // Letter must be in hod_review status
        return $letterRequest->status === 'hod_review';
    }

    /**
     * Determine whether the user can sign as CoD.
     */
    public function codSign(User $user, LetterRequest $letterRequest): bool
    {
        // Must be university staff (CoD role or admin)
        if (!($user->isUniversity() || $user->isAdmin())) {
            return false;
        }

        // For CoD, we typically check if they have a higher authority role
        // This could be refined based on actual role system (e.g., 'cod' role)
        if ($user->isAdmin()) {
            return $letterRequest->status === 'cod_review';
        }

        // Check if user is a lecturer with department head responsibilities
        // In many systems, CoD is a specific role - here we allow any university staff
        // who can act as CoD for their department
        return $this->isInSameDepartment($user, $letterRequest)
            && $letterRequest->status === 'cod_review';
    }

    /**
     * Check if the user belongs to the same department as the letter request.
     * Letter request department is determined by student's program or template's department.
     */
    private function isInSameDepartment(User $user, LetterRequest $letterRequest): bool
    {
        // If user is admin, they can access all
        if ($user->isAdmin()) {
            return true;
        }

        // Get user's department via Lecturer profile
        $lecturer = Lecturer::query()->where('user_id', $user->id)->first();
        if (!$lecturer || !$lecturer->department_id) {
            return false;
        }

        // Check against student's program department
        $student = $letterRequest->student;
        if ($student && $student->program_id) {
            $studentDeptId = $student->program->parent_id ?? $student->program_id;
            if ($lecturer->department_id === $studentDeptId) {
                return true;
            }
        }

        // Check against template's department
        if ($letterRequest->template && $letterRequest->template->department_id) {
            if ($lecturer->department_id === $letterRequest->template->department_id) {
                return true;
            }
        }

        return false;
    }
}