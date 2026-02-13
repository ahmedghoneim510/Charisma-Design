<?php

namespace App\Http\Controllers\Api\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Auth\{ChangeMobileRequest,
    ChangePasswordRequest,
    DetectUserByPhoneRequest,
    ForgetPasswordRequest,
    LoginClientRequest,
    RegisterClientRequest,
    ResetPasswordRequest,
    SendOTPRequest,
    VerifyOTPRequest,};
use App\Http\Resources\Api\Auth\ClientResource;
use App\Models\{AuthenticatableOtp, User};
use App\Services\Api\Auth\AuthClientService;
use App\Traits\ApiResponseTrait;
use Carbon\Carbon;
use Illuminate\Http\{JsonResponse, Request};
use Laravel\Sanctum\PersonalAccessToken;

/**
 * @group App Client
 * Manage Client App Apis
 *
 * @subGroup Auth
 * @subgroupDescription Auth Cycle Apis
 */
class AuthController extends Controller
{
    use ApiResponseTrait;

    private $authClientService;

    private string $modelResource = ClientResource::class;
    private array $relations = [];

    public function __construct(AuthClientService $authClientService)
    {
        $this->authClientService = $authClientService;
    }

    /**
     * Client Login.
     *
     * an API which Offers a mean to login a client
     * @unauthenticated
     * @header Api-Key xx
     * @header Api-Version v1
     * @header Accept-Language ar
     */
    public function login(LoginClientRequest $request): JsonResponse
    {
        return $this->respondWithModelData(
            new ClientResource(
                $this->authClientService->login($request)
            )
        );
    }

    public function detectUserByPhone(DetectUserByPhoneRequest $request)
    {
        $user = User::with([ 'latestOTPToken'])
            ->where('phone', $request->input('phone'))->first();

        if (!$user) {
            return $this->respondWithError(__('dashboard.wrong phone'));
        }


        $user->is_active = $user->password != null ? true : false;
        $user->access_token = $user->createToken('snctumToken', $abilities ?? [])->plainTextToken;
        $this->addTokenExpiration($user->access_token);

        if (is_null($user->latestOTPToken) || !$user->latestOTPToken->isValid()) {
            $user->OTP = randomCode(6, 1);
            $user->latestOTPToken = new AuthenticatableOtp(['code' => $user->OTP]);
            $user->OTPTokens()->save($user->latestOTPToken);
        } else {
            $user->OTP = $user->latestOTPToken->code;
        }

        //        $sms = sendSMS(__('messages.otp_message', ['code' => $user->OTP]), $user->phone);
        //        $user->sms = $sms["sms"];


        return $this->respondWithArray([
            'data' => $user
        ]);
    }

    protected function addTokenExpiration($accessToken): void
    {
        $expirationTime = Carbon::now()->addDays(90);
        $personalAccessToken = PersonalAccessToken::findToken($accessToken);
        $personalAccessToken->expires_at = $expirationTime;
        $personalAccessToken->save();
    }

    /**
     * Client Register.
     *
     * an API which Offers a mean to register a new client
     * @unauthenticated
     * @header Api-Key xx
     * @header Api-Version v1
     * @header Accept-Language ar
     */
    public function register(RegisterClientRequest $request): JsonResponse
    {
        return $this->respondWithModelData(
            new ClientResource(
                $this->authClientService->register(
                    request: $request
                )
            )
        );
    }

    /**
     * Send OTP To Mobile Number.
     *
     * an API which Offers a mean to Send OTP To Mobile Number.
     * @unauthenticated
     * @header Api-Key xx
     * @header Api-Version v1
     * @header Accept-Language ar
     */
    public function sendOTP(SendOTPRequest $request)
    {
        $user = $request->user();
        $this->authClientService->sendOTP($request);
        return $this->respondWithSuccess(__('OTP Sent Successfully'));
    }

    /**
     * Re-Send OTP.
     *
     * an API which Offers a mean to Re-Send OTP.
     * @authenticated
     * @header Api-Key xx
     * @header Api-Version v1
     * @header Accept-Language ar
     */
    public function resendOTP(Request $request): JsonResponse
    {
        return $this->respondWithArray(
            app()->isLocal() ? [
                'verification_code' =>
                    $this->authClientService->resendOTP($request)->OTP
            ] : []
        );
    }

    /**
     * OTP Verification.
     *
     * an API which Offers a mean to verify user otp
     * @authenticated
     * @header Api-Key xx
     * @header Api-Version v1
     * @header Accept-Language ar
     */
    public function verifyOTP(VerifyOTPRequest $request): JsonResponse
    {
        return $this->authClientService->verifyOTP($request);
    }

    /**
     * Client New Password.
     *
     * an API which Offers a mean to set new password for logged out clients after verification step.
     * @authenticated
     * @header Api-Key xx
     * @header Api-Version v1
     * @header Accept-Language ar
     */
    public function resetpassword(ResetPasswordRequest $request): JsonResponse
    {
        return $this->authClientService->resetPassword($request);
    }

    /**
     * Client Change Password.
     *
     * an API which Offers a mean to Change password for logged in client.
     * @authenticated
     * @header Api-Key xx
     * @header Api-Version v1
     * @header Accept-Language ar
     */
    public function changePassword(ChangePasswordRequest $request): JsonResponse
    {
        return $this->authClientService->changePassword($request);
    }

    /**
     * Client Forget Password.
     *
     * an API which Offers a mean to reset client password for logged out clients.
     * @unauthenticated
     * @header Api-Key xx
     * @header Api-Version v1
     * @header Accept-Language ar
     */
    public function forgetPassword(ForgetPasswordRequest $request)
    {
        $data = $this->authClientService->forgetPassword($request);

        return $this->respondWithModelData(
            new ClientResource(
                $data
            )
        );
    }

    /**
     * can Client Change Mobile.
     *
     * an API which Offers a mean to check if client can change mobile number if can send OTP.
     * @authenticated
     * @header Api-Key xx
     * @header Api-Version v1
     * @header Accept-Language ar
     */
    public function canChangeMobile(ChangeMobileRequest $request): JsonResponse
    {
        return $this->respondWithArray(
            app()->isLocal() ? [
                'verification_code' =>
                    $this->authClientService->canChangeMobile($request)->OTP
            ] : []
        );
    }

    /**
     * Client Change Mobile.
     *
     * an API which Offers a mean to change client mobile number.
     * @authenticated
     * @header Api-Key xx
     * @header Api-Version v1
     * @header Accept-Language ar
     */
    public function changeMobile(ChangeMobileRequest $request): JsonResponse
    {
        return $this->respondWithModelData(
            new ClientResource(
                $this->authClientService->changeMobile($request)
            )
        );
    }

    /**
     * Client Profile.
     *
     * an API which Offers a mean to login a client
     * @authenticated
     * @header Api-Key xx
     * @header Api-Version v1
     * @header Accept-Language ar
     */
    public function profile(Request $request): JsonResponse
    {
        return $this->respondWithModelData(
            new ClientResource(
                $this->authClientService->profile($request)
            )
        );
    }

    /**
     * Client logout.
     *
     * an API which Offers a mean to logout a client
     * @authenticated
     * @header Api-Key xx
     * @header Api-Version v1
     * @header Accept-Language ar
     */
    public function logout(Request $request)
    {
        $this->authClientService->logout($request);
        return $this->respondWithSuccess(
            __('Logged out Successfully')
        );
    }

    /**
     * Client Delete Account.
     *
     * an API which Offers a mean to delete a client account
     * @authenticated
     * @header Api-Key xx
     * @header Api-Version v1
     * @header Accept-Language ar
     */
    public function deleteAccount(Request $request): JsonResponse
    {
        return $this->authClientService->deleteAccount($request);
    }



    //    public static function generateAndSaveOTP($user)
    //    {
    //        if (is_null($user->latestOTPToken) || !$user->latestOTPToken->isValid()) {
    //            $otpCode = self::generateOTP(6);
    //            $user->latestOTPToken = new AuthenticatableOtp(['code' => $otpCode]);
    //            $user->OTPTokens()->save($user->latestOTPToken);
    //        } else {
    //
    //            $otpCode = $user->latestOTPToken->code;
    //        }
    //
    //        $user->OTP = $otpCode;
    //
    //
    //    }
    //
    //    public static function generateOTP($length)
    //    {
    //        return str_pad(random_int(0, 10 ** $length - 1), $length, '0', STR_PAD_LEFT);
    //    }
}
