<?php

use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Redirector;
use Inertia\Inertia;

if (! function_exists('successRedirectBack')) {
    function successRedirectBack(string $message): RedirectResponse
    {
        return redirect()->back()->with('success', $message);
    }
}
if (! function_exists('successRedirectBackWithData')) {
    function successRedirectBackWithData(string $message, array $data = []): RedirectResponse
    {
        $response = redirect()->back()->with('success', $message);

        // Add each data item to the session individually
        foreach ($data as $key => $value) {
            $response->with($key, $value);
        }

        return $response;
    }
}
if (! function_exists('errorRedirectBack')) {
    function errorRedirectBack($message, $file, $line): RedirectResponse
    {
        $message = $message.' file: '.$file.'line: '.$line;

        return redirect()->back()->with('error', config('app.env') == 'local' ? $message : 'Something Went Wrong.!');
    }
}
if (! function_exists('errorRedirectBackWithMessage')) {
    function errorRedirectBackWithMessage($message): RedirectResponse
    {

        return redirect()->back()->with('error', $message);
    }
}
if (! function_exists('redirectRoute')) {
    function redirectRoute($route, $type, $message, $params = []): RedirectResponse
    {
        if (count($params) > 0) {
            return redirect()->route($route, $params)->with($type, $message);
        }

        return redirect()->route($route)->with($type, $message);
    }
}
/**
 * @param  array  $data  ['input' => 'error message']
 */
if (! function_exists('RedirectBackWithErrors')) {
    function redirectBackWithErrors(array $data): RedirectResponse
    {
        return redirect()->back()->withErrors($data);
    }
}

if (! function_exists('successResponse')) {
    function successResponse(array $data = [], string $message = 'Success', int $code = 200): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => $message,
            'data' => $data,
        ], $code);
    }
}

if (! function_exists('errorResponse')) {
    function errorResponse(string $message = 'Something went wrong', int $code = 500): JsonResponse
    {
        return response()->json([
            'success' => false,
            'message' => $message,
        ], $code);
    }
}

if (! function_exists('inertiaSuccessRedirectBack')) {
    function inertiaSuccessRedirectBack(string $message): RedirectResponse
    {
        Inertia::flash('success', $message);

        return redirect()->back();
    }
}

if (! function_exists('inertiaErrorRedirectBack')) {
    function inertiaErrorRedirectBack(string $message, $errors = null): RedirectResponse
    {
        Inertia::flash('error', $message);

        return redirect()->back()->withErrors([
            'message' => $errors ? $errors : "'Something went wrong. Please try again later.'",
        ]);
    }
}

if (! function_exists('inertiaRedirectWithSuccess')) {
    function inertiaRedirectWithSuccess(string $message): Redirector
    {
        Inertia::flash('success', $message);

        return redirect();
    }
}
