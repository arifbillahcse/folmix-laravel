@component('admin::emails.layout')
    <div style="margin-bottom: 34px;">
        <p style="font-weight: bold;font-size: 20px;color: #121A26;line-height: 24px;margin-bottom: 24px">
            @lang('admin::app.account.emails.common.dear', ['admin_name' => $recipient->name]),
        </p>

        <p style="font-size: 16px;color: #384860;line-height: 24px;">
            @lang('admin::app.account.emails.login-alert.greeting')
        </p>
    </div>

    <div style="background: #F8F9FA;border: 2px solid #060C3B;border-radius: 4px;padding: 20px;margin-bottom: 40px;">
        <p style="font-size: 14px;color: #384860;line-height: 24px;margin-bottom: 8px;">
            <strong>@lang('admin::app.account.emails.login-alert.name-label'):</strong> {{ $actor->name }} ({{ $actor->email }})
        </p>

        <p style="font-size: 14px;color: #384860;line-height: 24px;margin-bottom: 8px;">
            <strong>@lang('admin::app.account.emails.login-alert.time-label'):</strong> {{ $loggedInAt }}
        </p>

        <p style="font-size: 14px;color: #384860;line-height: 24px;margin: 0;">
            <strong>@lang('admin::app.account.emails.login-alert.ip-label'):</strong> {{ $ipAddress }}
        </p>
    </div>

    <p style="font-size: 14px;color: #384860;line-height: 20px;">
        @lang('admin::app.account.emails.login-alert.footer')
    </p>
@endcomponent
