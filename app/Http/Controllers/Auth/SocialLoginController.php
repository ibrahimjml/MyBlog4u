<?php

namespace App\Http\Controllers\Auth;

use App\Actions\Social\AuthenticateSocialUserAction;
use App\Actions\Social\RedirectToSocialProviderAction;
use App\DTOs\Auth\SocialLoginResult;
use App\Http\Controllers\Controller;
use App\Services\SocialService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class SocialLoginController extends Controller
{
    public function redirectToProvider(
        string $provider,
        Request $request,
        RedirectToSocialProviderAction $action,
    ): RedirectResponse|JsonResponse {
        $this->ensureProviderIsAvailable($provider);

        $redirect = $action->execute($provider);

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'redirect' => $redirect->getTargetUrl(),
            ]);
        }

        return $redirect;
    }

    public function handleProviderCallback(
        string $provider,
        Request $request,
        AuthenticateSocialUserAction $action,
    ): RedirectResponse|JsonResponse {
        $this->ensureProviderIsAvailable($provider);

        $result = $action->execute($provider);

        return $result->success
            ? $this->successResponse($result, $request)
            : $this->failureResponse($result->message, $request);
    }

    protected function ensureProviderIsAvailable(string $provider): void
    {
        abort_if(! SocialService::isEnabled() || ! SocialService::isProviderEnabled($provider), 404);
    }

    private function successResponse(SocialLoginResult $result, Request $request): RedirectResponse|JsonResponse
    {
        $redirect = $result->redirect ?: route('home');

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => $result->message,
                'require_2fa' => $result->requireTwoFactor,
                'redirect' => $redirect,
            ]);
        }

        if ($result->message) {
            toastr()->success($result->message, ['timeOut' => 1500]);
        }

        return redirect()->to($redirect);
    }

    private function failureResponse(string $message, Request $request): RedirectResponse|JsonResponse
    {
        if ($request->expectsJson()) {
            return response()->json([
                'success' => false,
                'message' => $message,
            ], 422);
        }

        toastr()->error($message, ['timeOut' => 2000]);

        return redirect()->to(route('login'));
    }
}
