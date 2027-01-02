<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\JobHiring;
use Illuminate\Auth\Access\HandlesAuthorization;

class JobHiringPolicy
{
    use HandlesAuthorization;

    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:JobHiring');
    }

    public function view(AuthUser $authUser, JobHiring $jobHiring): bool
    {
        return $authUser->can('View:JobHiring');
    }

    public function create(AuthUser $authUser): bool
    {
        if ($authUser->hasRole('admin')) {
            return false;
        }

        return $authUser->can('Create:JobHiring');
    }

    public function update(AuthUser $authUser, JobHiring $jobHiring): bool
    {
        return $authUser->can('Update:JobHiring');
    }

    public function delete(AuthUser $authUser, JobHiring $jobHiring): bool
    {
        return $authUser->can('Delete:JobHiring');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:JobHiring');
    }

    public function restore(AuthUser $authUser, JobHiring $jobHiring): bool
    {
        return $authUser->can('Restore:JobHiring');
    }

    public function forceDelete(AuthUser $authUser, JobHiring $jobHiring): bool
    {
        return $authUser->can('ForceDelete:JobHiring');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:JobHiring');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:JobHiring');
    }

    public function replicate(AuthUser $authUser, JobHiring $jobHiring): bool
    {
        return $authUser->can('Replicate:JobHiring');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:JobHiring');
    }
}
