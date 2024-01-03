<?php

namespace App\Http\Controllers;

use App\Repository\UserRepositoryInterface;
use Psr\Container\ContainerExceptionInterface;
use Psr\Container\NotFoundExceptionInterface;

class UserController extends Controller
{
    private UserRepositoryInterface $userRepository;

    public function __construct(UserRepositoryInterface $userRepository)
    {
        $this->userRepository = $userRepository;
    }

    public function list(): array
    {
        return $this->userRepository->getAllUsers();
    }

    public function activate(int $id): void
    {
        $this->userRepository->activate($id);
    }

    public function destroy(int $id): \Illuminate\Http\RedirectResponse
    {
        $this->userRepository->destroy($id);

        return redirect()->route('users.list');
    }

    /**
     * @throws ContainerExceptionInterface
     * @throws NotFoundExceptionInterface
     */
    public function assignBook(): void
    {
        $userId = request()->get('userId');
        $bookId = request()->get('bookId');

        $this->userRepository->assignBook($userId, $bookId);
    }
}
