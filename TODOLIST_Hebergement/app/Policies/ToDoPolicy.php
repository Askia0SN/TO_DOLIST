<?php

namespace App\Policies;

use App\Models\User;
use App\Models\ToDo;

class ToDoPolicy
{
    /**
     * Perform pre-authorization checks.
     */
    public function before(User $user, string $ability): bool|null
    {
        return null;
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, ToDo $toDo): bool
    {
        return $user->getKey() === data_get($toDo, 'user_id');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, ToDo $toDo): bool
    {
        return $user->getKey() === data_get($toDo, 'user_id');
    }
}
