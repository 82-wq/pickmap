<div style="direction: rtl;max-width: 650px;display: block;margin: auto;border: 1px solid #d8d8d8;border-radius: 25px">
    @include('emails.inc.emailFixedHeader')
    <div style="padding: 0px 20px; line-height: 1.5;font-family: 'Vazir', Tahoma, sans-serif;color: #323232 !important;">
        <p>
            کاربر گرامی
        </p>
        <p>
            کد زیر جهت تایید ایمیل شما ارسال شده است.
        </p>
        <p>
            در صورتی که این درخواست از سمت شما ارسال نشده، این ایمیل را نادیده بگیرید.
        </p>
        <p>
           کد تایید ایمیل شما:
            <span style="font-weight: bold;">{{ isset($code) ? $code : '---' }}</span>
        </p>
        <p>
            با تشکر .
            <a href="https://app.visapickmap.com">موسسه مهاجرتی ویزاپیک</a>
        </p>
    </div>
    @include('emails.inc.emailFixedFooter')
</div>
