<?php

namespace App\Exceptions;

use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Spatie\Permission\Exceptions\UnauthorizedException;
use Symfony\Component\HttpKernel\Exception\HttpException;

class Handler extends ExceptionHandler
{
    /**
     * A list of the exception types that are not reported.
     *
     * @var array
     */
    protected $dontReport = [
        //
    ];

    /**
     * A list of the inputs that are never flashed for validation exceptions.
     *
     * @var array
     */
    protected $dontFlash = [
        'password',
        'password_confirmation',
    ];

    /**
     * Register the exception handling callbacks for the application.
     *
     * @return void
     */
    public function register()
    {
        $this->renderable(function (UnauthorizedException $e, $request) {
            $permissions = $e->getRequiredPermissions();
            $message = permission_denied_message($permissions ? implode(', ', $permissions) : null);

            if ($request->expectsJson()) {
                return response()->json(['message' => $message], 403);
            }

            return redirect()->back()->with('fail', $message);
        });

        $this->renderable(function (AuthorizationException $e, $request) {
            $message = $e->getMessage() ?: 'This action is unauthorized.';
            if (stripos($message, 'Missing permission:') === false && $message !== 'This action is unauthorized.') {
                $message = permission_denied_message(null, $message);
            } elseif ($message === 'This action is unauthorized.') {
                $message = permission_denied_message();
            }

            if ($request->expectsJson()) {
                return response()->json(['message' => $message], 403);
            }

            return redirect()->back()->with('fail', $message);
        });

        $this->renderable(function (HttpException $e, $request) {
            if ($e->getStatusCode() !== 403) {
                return null;
            }

            $message = $e->getMessage() ?: permission_denied_message();
            if (stripos($message, 'Missing permission:') === false && stripos($message, 'permission') === false) {
                $message = permission_denied_message(null, $message === 'Forbidden' ? null : $message);
            }

            if ($request->expectsJson()) {
                return response()->json(['message' => $message], 403);
            }

            return redirect()->back()->with('fail', $message);
        });
    }
}
