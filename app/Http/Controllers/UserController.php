<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\UserService;
use App\Http\Resources\UserResource;
use App\Helpers\ResponseHelper;
use App\Http\Requests\User\AddUser;
use App\Http\Requests\User\UpdateUser;
use App\Models\User;
use Symfony\Component\HttpFoundation\Response;

class UserController extends Controller
{

    protected $userService;

    public function __construct(UserService $userService)
    {
        $this->userService = $userService;
    }

    // Funtion to Get Users List
    public function index()
    {
        $users_list = $this->userService->getUsersList();
        return ResponseHelper::success(
            UserResource::collection($users_list),
            ResponseHelper::message('api.user_index'),
        Response::HTTP_OK);
    }

    //  Funtion to Get User Details
    public function show(User $user)
    {

        $user_details =  $this->userService->getUserDetails($user);

        if (!$user_details) {
            $message = ResponseHelper::message('api.not_found');

            return ResponseHelper::error($message, (object) $message, Response::HTTP_NOT_FOUND);
        }

        return ResponseHelper::success(
            new UserResource($user_details),
            ResponseHelper::message('api.user_show'),
        Response::HTTP_OK);

    }

    public function store(AddUser $request)
    {
        $user = $this->userService->addNewUser($request->validated(), $request->user()->id);

        return ResponseHelper::success(
            new UserResource($user),
            ResponseHelper::message('api.user_store'),
            Response::HTTP_CREATED
        );
    }

    public function update(UpdateUser $request, User $user)
    {
        $user = $this->userService->updateUser($request->validated(), $user, $request->user()->id);

        return ResponseHelper::success(
            new UserResource($user),
            ResponseHelper::message('api.user_update'),
            Response::HTTP_CREATED
        );
    }

    public function destroy(User $user)
    {
        $this->userService->deleteUser($user);

        return ResponseHelper::success(
            null,
            ResponseHelper::message('api.user_destroy'),
            Response::HTTP_OK
        );
    }
}
