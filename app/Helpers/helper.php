
<?php

use App\Models\TimelineLog;
use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Auth;


if (!function_exists('make_log')) {
    function logActivity($action, $model, $old = null)
    {
        // dd($user_id);
        ActivityLog::create([
            'user_id'    => auth()->id(),
            'action'     => $action,
            'model_type' => get_class($model),
            'model_id'  => $model->id,
            'old_values' => $old,
            'new_values' => $model->getAttributes(),
            'ip_address' => request()->ip(),
        ]);

        // send_push_notificaton($user_id, $user_name, $action, $desc);
    }
}
// if (!function_exists('send_push_notificaton')) {
//     function send_push_notificaton($user_id, $user_name, $action, $desc)
//     {
//         // dd($user_id, $user_name, $action, $desc);

//         $tenant = Tenant::where('child_id', $user_id)->first();
//         if ($tenant == null) {
//             $notifiable_tenant = Tenant::where('owner_id', auth()->user()->id)->get()->pluck('child_id');
//         } else {
//             $notifiable_tenant = Tenant::where('owner_id', $tenant->owner_id)->get()->pluck('child_id');
//         }
//         $notifiable_tenant = $notifiable_tenant->push($user_id);
//         //   dd($notifiable_tenant);
//         $notifiable = User::whereNotNull('device_token')->whereIn('id', $notifiable_tenant)->get()->pluck('device_token')->first();
//         //  dd($notifiable_tenant   );

//         $serviceAccountPath = base_path('/public/bridgeline-54be0-f329f622b9d2.json');
//         // dd($serviceAccountPath);
//         // Step 1: Create the Google Client
//         $client = new Client();
//         $client->setAuthConfig($serviceAccountPath);
//         $client->addScope('https://www.googleapis.com/auth/firebase.messaging');
//         // Get the OAuth 2.0 access token
//         // dd($client->fetchAccessTokenWithAssertion());
//         $accessToken = $client->fetchAccessTokenWithAssertion()['access_token'];
//         // Step 2: Send Push Notification using the access token
//         // dd($notifiable);
//         $data = [
//             "message" => [
//                 "token" => '' . $notifiable . '', // The device registration token
//                 "notification" => [
//                     "title" => $action,
//                     "body" => $desc,
//                 ],
//             ]
//         ];

//         $dataString = json_encode($data);

//         $headers = [
//             'Authorization: Bearer ' . $accessToken,
//             'Content-Type: application/json',
//         ];

//         $ch = curl_init();
//         curl_setopt($ch, CURLOPT_URL, 'https://fcm.googleapis.com/v1/projects/bridgeline-54be0/messages:send');
//         curl_setopt($ch, CURLOPT_POST, true);
//         curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
//         curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
//         curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
//         curl_setopt($ch, CURLOPT_POSTFIELDS, $dataString);

//         $response = curl_exec($ch);
//         curl_close($ch);
//         // dd($response);

//     }
// }
