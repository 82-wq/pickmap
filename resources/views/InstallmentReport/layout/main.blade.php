<html>
<!DOCTYPE html>
<html lang="en" dir="ltr" class="no-js">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Certificate</title>

    <link rel="stylesheet" href="/installment-assets/scss/installment-report.css">

    <link rel="stylesheet" href="/installment-assets/css/print.css">

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            // theme: {
            //     colors: {
            //         clifford: '#da373d',
            //     }
            // }
        }
    </script>
</head>

<body class="m-0 p-0 bg-slate-100">
    <div class="fixed top-5 left-10">
        <button type="button" class="bg-orange-500 text-dark px-4 py-2 rounded-lg"  id="btn-print" onclick="javascript:window.print()" value="print">پرینت فاکتور</button>
    </div>
    <div class="w-[794px] h-[1050px] bg-white m-auto shadow px-8 overflow-hidden">
        <header class="w-full	h-[140px]">
            <div class="flex justify-between items-start">
                <div class=" mt-4">
                    <ul>
                        <li>
                            <div class="bg-slate-100 rounded-lg w-[200px] h-[30px] mb-2 px-1 flex justify-between items-center">
                                <span class="text-sm">No:</span>
                                <span class="w-[145px] h-[24px] bg-white px-1 text-xs rounded-lg flex items-center">
                                    {{ $installmentLog->installment_id }}
                                </span>
                            </div>
                        </li>
                        <li>
                            <div class="bg-slate-100 rounded-lg w-[200px] h-[30px] mb-2 px-1 flex justify-between items-center">
                                <span class="text-sm">Date:</span>
                                <span class="w-[145px] h-[24px] bg-white px-1 text-xs rounded-lg flex items-center">
                                    {{ $installmentLog->show_created_at }}
                                </span>
                            </div>
                        </li>
                        <li>
                            <div class="bg-slate-100 rounded-lg w-[200px] h-[30px] mb-2 px-1 flex justify-between items-center">
                                <span class="text-sm">Index:</span>
                                <span class="w-[145px] h-[24px] bg-white px-1 text-xs rounded-lg flex items-center">
                                    1047
                                </span>
                            </div>
                        </li>
                    </ul>
                </div>
                <div class="">
                    <img src="{{ asset('/installment-assets/images/logo-2.png') }}"
                         class="w-[130px] rounded-b-xl shadow-lg shadow-gray-100" alt="">
                </div>
            </div>
        </header>
        <div class="h-[852px] w-full py-4" id="content">
            <div class="h-[75px]"></div>
            <div>
                @yield('content')
            </div>
            <div class="flex justify-end mt-10">
                <div class="text-center">
                    <p>Regards</p>
                    <h6>VISAPICK</h6>
                    <div class="flex justify-content-end gap-2">
                        <img src="/installment-assets/images/signiture.png" class="w-[130px] h-[75px]" alt="sign-image">
                        <img src="/installment-assets/images/stamp.png" class="w-[130px]" alt="sign-image">
                    </div>
                </div>
            </div>
            @stack('more_text')
        </div>
        <footer class="w-full h-[58px] shadow-x">
            <img src="{{ asset('/installment-assets/images/footer.png') }}" class="rounded-t-lg" alt="">
        </footer>
    </div>
</body>

</html>



