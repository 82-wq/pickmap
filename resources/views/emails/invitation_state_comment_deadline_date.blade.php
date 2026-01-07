<div style="direction: rtl;max-width: 650px;display: block;margin: auto;border: 1px solid #d8d8d8;border-radius: 25px">
    @include('emails.inc.emailFixedHeader')
    <div style="padding: 0px 20px; line-height: 1.5;font-family: 'Vazir', Tahoma, sans-serif;color: #323232">
        <p>
            یادآوری
        </p>
        <p>
            ددلاین کامنت سازمان ایالت برای
            {{ isset($full_name) ? $full_name : '---' }}
            تاریخ
            {{ isset($state_comment_deadline) ? $state_comment_deadline : '---' }}
            می‌باشد.
            لطفا بررسی کنید.
        </p>
        <p>
            <a href="{{  isset($link) ? $link : 'https://visapickmap.com/dashboard' }}">
                لینک ورود به پرونده
            </a>
        </p>
        <p>
            با تشکر .
            <a href="https://visapickmap.com/dashboard">ویزاپیک</a>
        </p>
    </div>
    @include('emails.inc.emailFixedFooter')
</div>
