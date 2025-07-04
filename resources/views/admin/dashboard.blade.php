@extends('admin.layouts.app')

@section('title', ' Trang Quản trị')
@section('contents')
    <style>
        .four-session {
            margin-bottom: 50px;
        }

        .container-main {
            margin-top: -50px;
        }
    </style>
    <div class="animate__animated p-6" :class="[$store . app . animation]">
        <div class="mb-6 grid grid-cols-1 gap-6 text-white sm:grid-cols-2 xl:grid-cols-4 four-session">
            <div class="panel bg-gradient-to-r from-cyan-500 to-cyan-400">
                <div class="flex justify-between">
                    <div class="text-md font-semibold ltr:mr-1 rtl:ml-1">Users Visit</div>
                    <div x-data="dropdown" @click.outside="open = false" class="dropdown">
                        <a href="javascript:;" @click="toggle">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"
                                class="h-5 w-5 opacity-70 hover:opacity-80">
                                <circle cx="5" cy="12" r="2" stroke="currentColor" stroke-width="1.5"></circle>
                                <circle opacity="0.5" cx="12" cy="12" r="2" stroke="currentColor" stroke-width="1.5">
                                </circle>
                                <circle cx="19" cy="12" r="2" stroke="currentColor" stroke-width="1.5"></circle>
                            </svg>
                        </a>
                        <ul x-show="open" x-transition="" x-transition.duration.300ms=""
                            class="text-black ltr:right-0 rtl:left-0 dark:text-white-dark" style="display: none;">
                            <li><a href="javascript:;" @click="toggle">View Report</a></li>
                            <li><a href="javascript:;" @click="toggle">Edit Report</a></li>
                        </ul>
                    </div>
                </div>
                <div class="mt-5 flex items-center">
                    <div class="text-3xl font-bold ltr:mr-3 rtl:ml-3">$170.46</div>
                    <div class="badge bg-white/30">+ 2.35%</div>
                </div>
                <div class="mt-5 flex items-center font-semibold">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"
                        class="h-5 w-5 shrink-0 ltr:mr-2 rtl:ml-2">
                        <path opacity="0.5"
                            d="M3.27489 15.2957C2.42496 14.1915 2 13.6394 2 12C2 10.3606 2.42496 9.80853 3.27489 8.70433C4.97196 6.49956 7.81811 4 12 4C16.1819 4 19.028 6.49956 20.7251 8.70433C21.575 9.80853 22 10.3606 22 12C22 13.6394 21.575 14.1915 20.7251 15.2957C19.028 17.5004 16.1819 20 12 20C7.81811 20 4.97196 17.5004 3.27489 15.2957Z"
                            stroke="currentColor" stroke-width="1.5"></path>
                        <path
                            d="M15 12C15 13.6569 13.6569 15 12 15C10.3431 15 9 13.6569 9 12C9 10.3431 10.3431 9 12 9C13.6569 9 15 10.3431 15 12Z"
                            stroke="currentColor" stroke-width="1.5"></path>
                    </svg>
                    Last Week 44,700
                </div>
            </div>
            <div class="panel bg-gradient-to-r from-violet-500 to-violet-400">
                <div class="flex justify-between">
                    <div class="text-md font-semibold ltr:mr-1 rtl:ml-1">Sessions</div>
                    <div x-data="dropdown" @click.outside="open = false" class="dropdown">
                        <a href="javascript:;" @click="toggle">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"
                                class="h-5 w-5 opacity-70 hover:opacity-80">
                                <circle cx="5" cy="12" r="2" stroke="currentColor" stroke-width="1.5"></circle>
                                <circle opacity="0.5" cx="12" cy="12" r="2" stroke="currentColor" stroke-width="1.5">
                                </circle>
                                <circle cx="19" cy="12" r="2" stroke="currentColor" stroke-width="1.5"></circle>
                            </svg>
                        </a>
                        <ul x-show="open" x-transition="" x-transition.duration.300ms=""
                            class="text-black ltr:right-0 rtl:left-0 dark:text-white-dark" style="display: none;">
                            <li><a href="javascript:;" @click="toggle">View Report</a></li>
                            <li><a href="javascript:;" @click="toggle">Edit Report</a></li>
                        </ul>
                    </div>
                </div>
                <div class="mt-5 flex items-center">
                    <div class="text-3xl font-bold ltr:mr-3 rtl:ml-3">74,137</div>
                    <div class="badge bg-white/30">- 2.35%</div>
                </div>
                <div class="mt-5 flex items-center font-semibold">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"
                        class="h-5 w-5 shrink-0 ltr:mr-2 rtl:ml-2">
                        <path opacity="0.5"
                            d="M3.27489 15.2957C2.42496 14.1915 2 13.6394 2 12C2 10.3606 2.42496 9.80853 3.27489 8.70433C4.97196 6.49956 7.81811 4 12 4C16.1819 4 19.028 6.49956 20.7251 8.70433C21.575 9.80853 22 10.3606 22 12C22 13.6394 21.575 14.1915 20.7251 15.2957C19.028 17.5004 16.1819 20 12 20C7.81811 20 4.97196 17.5004 3.27489 15.2957Z"
                            stroke="currentColor" stroke-width="1.5"></path>
                        <path
                            d="M15 12C15 13.6569 13.6569 15 12 15C10.3431 15 9 13.6569 9 12C9 10.3431 10.3431 9 12 9C13.6569 9 15 10.3431 15 12Z"
                            stroke="currentColor" stroke-width="1.5"></path>
                    </svg>
                    Last Week 84,709
                </div>
            </div>
            <div class="panel bg-gradient-to-r from-blue-500 to-blue-400">
                <div class="flex justify-between">
                    <div class="text-md font-semibold ltr:mr-1 rtl:ml-1">Time On-Site</div>
                    <div x-data="dropdown" @click.outside="open = false" class="dropdown">
                        <a href="javascript:;" @click="toggle">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"
                                class="h-5 w-5 opacity-70 hover:opacity-80">
                                <circle cx="5" cy="12" r="2" stroke="currentColor" stroke-width="1.5"></circle>
                                <circle opacity="0.5" cx="12" cy="12" r="2" stroke="currentColor" stroke-width="1.5">
                                </circle>
                                <circle cx="19" cy="12" r="2" stroke="currentColor" stroke-width="1.5"></circle>
                            </svg>
                        </a>
                        <ul x-show="open" x-transition="" x-transition.duration.300ms=""
                            class="text-black ltr:right-0 rtl:left-0 dark:text-white-dark" style="display: none;">
                            <li><a href="javascript:;" @click="toggle">View Report</a></li>
                            <li><a href="javascript:;" @click="toggle">Edit Report</a></li>
                        </ul>
                    </div>
                </div>
                <div class="mt-5 flex items-center">
                    <div class="text-3xl font-bold ltr:mr-3 rtl:ml-3">38,085</div>
                    <div class="badge bg-white/30">+ 1.35%</div>
                </div>
                <div class="mt-5 flex items-center font-semibold">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"
                        class="h-5 w-5 shrink-0 ltr:mr-2 rtl:ml-2">
                        <path opacity="0.5"
                            d="M3.27489 15.2957C2.42496 14.1915 2 13.6394 2 12C2 10.3606 2.42496 9.80853 3.27489 8.70433C4.97196 6.49956 7.81811 4 12 4C16.1819 4 19.028 6.49956 20.7251 8.70433C21.575 9.80853 22 10.3606 22 12C22 13.6394 21.575 14.1915 20.7251 15.2957C19.028 17.5004 16.1819 20 12 20C7.81811 20 4.97196 17.5004 3.27489 15.2957Z"
                            stroke="currentColor" stroke-width="1.5"></path>
                        <path
                            d="M15 12C15 13.6569 13.6569 15 12 15C10.3431 15 9 13.6569 9 12C9 10.3431 10.3431 9 12 9C13.6569 9 15 10.3431 15 12Z"
                            stroke="currentColor" stroke-width="1.5"></path>
                    </svg>
                    Last Week 37,894
                </div>
            </div>
            <div class="panel bg-gradient-to-r from-fuchsia-500 to-fuchsia-400">
                <div class="flex justify-between">
                    <div class="text-md font-semibold ltr:mr-1 rtl:ml-1">Bounce Rate</div>
                    <div x-data="dropdown" @click.outside="open = false" class="dropdown">
                        <a href="javascript:;" @click="toggle">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"
                                class="h-5 w-5 opacity-70 hover:opacity-80">
                                <circle cx="5" cy="12" r="2" stroke="currentColor" stroke-width="1.5"></circle>
                                <circle opacity="0.5" cx="12" cy="12" r="2" stroke="currentColor" stroke-width="1.5">
                                </circle>
                                <circle cx="19" cy="12" r="2" stroke="currentColor" stroke-width="1.5"></circle>
                            </svg>
                        </a>
                        <ul x-show="open" x-transition="" x-transition.duration.300ms=""
                            class="text-black ltr:right-0 rtl:left-0 dark:text-white-dark" style="display: none;">
                            <li><a href="javascript:;" @click="toggle">View Report</a></li>
                            <li><a href="javascript:;" @click="toggle">Edit Report</a></li>
                        </ul>
                    </div>
                </div>
                <div class="mt-5 flex items-center">
                    <div class="text-3xl font-bold ltr:mr-3 rtl:ml-3">49.10%</div>
                    <div class="badge bg-white/30">- 0.35%</div>
                </div>
                <div class="mt-5 flex items-center font-semibold">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"
                        class="h-5 w-5 shrink-0 ltr:mr-2 rtl:ml-2">
                        <path opacity="0.5"
                            d="M3.27489 15.2957C2.42496 14.1915 2 13.6394 2 12C2 10.3606 2.42496 9.80853 3.27489 8.70433C4.97196 6.49956 7.81811 4 12 4C16.1819 4 19.028 6.49956 20.7251 8.70433C21.575 9.80853 22 10.3606 22 12C22 13.6394 21.575 14.1915 20.7251 15.2957C19.028 17.5004 16.1819 20 12 20C7.81811 20 4.97196 17.5004 3.27489 15.2957Z"
                            stroke="currentColor" stroke-width="1.5"></path>
                        <path
                            d="M15 12C15 13.6569 13.6569 15 12 15C10.3431 15 9 13.6569 9 12C9 10.3431 10.3431 9 12 9C13.6569 9 15 10.3431 15 12Z"
                            stroke="currentColor" stroke-width="1.5"></path>
                    </svg>
                    Last Week 50.01%
                </div>
            </div>
        </div>
        <div class="pt-5 mb-8 container-main">

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="panel h-96 rounded-lg overflow-hidden" x-data="revenueChart" x-init="init()">
                    <div class="mb-5 flex items-center dark:text-white-light">
                        <h5 class="text-lg font-semibold">Bảng thống kê sunworld</h5>
                    </div>
                    <div class="relative overflow-hidden">
                        <div x-ref="revenueChart" class="rounded-lg bg-white dark:bg-black" style="min-height: 325px;">

                        </div>
                    </div>
                </div>
                <div class="panel h-96 rounded-lg overflow-hidden" x-data="salesByCategoryChart" x-init="init()">
                    <div class="mb-5 flex items-center dark:text-white-light">
                        <h5 class="text-lg font-semibold">Phân loại khách hàng</h5>
                    </div>
                    <div class="overflow-hidden">
                        <div x-ref="salesByCategory" class="rounded-lg bg-white dark:bg-black" style="min-height: 325px;">
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    {{-- Thống kê vé bus --}}
    <div class="panel h-full">
        <div class="container py-4">
            <h5 class="text-lg font-semibold dark:text-white-light mb-5">Thống kê vé Bus</h5>

            <canvas id="busChart" width="400" height="200"></canvas>

            <div class="mt-4">
                <p><strong>Tổng số đơn:</strong> {{ $busStats['total'] }}</p>
                <ul>
                    <li>Đã thanh toán: {{ $busStats['paid'] }}</li>
                    <li>Chờ thanh toán: {{ $busStats['unpaid'] }}</li>
                    <li>Hoàn tiền: {{ $busStats['refund'] }}</li>
                    <li>Đã hủy: {{ $busStats['canceled'] }}</li>
                    <li>Hết hạn: {{ $busStats['expired'] }}</li>
                    <li>Tổng doanh thu: {{ number_format($busStats['revenue']) }}đ</li>
                </ul>
            </div>
        </div>
    </div>

    {{-- Thống kê vé Sunworld --}}
    <div class="panel h-full">
        <div class="container py-4">
            <h5 class="text-lg font-semibold dark:text-white-light mb-5">Thống kê vé Sunworld</h5>

            <canvas id="sunChart" width="400" height="200"></canvas>

            <div class="mt-4">
                <p><strong>Tổng số đơn:</strong> {{ $sunStats['total'] }}</p>
                <ul>
                    <li>Đã thanh toán: {{ $sunStats['paid'] }}</li>
                    <li>Chờ thanh toán: {{ $sunStats['unpaid'] }}</li>
                    <li>Hoàn tiền: {{ $sunStats['refund'] }}</li>
                    <li>Đã hủy: {{ $sunStats['canceled'] }}</li>
                    
                    
                </ul>
            </div>
        </div>
    </div>
</div>

    </div>
    <div>
        <div class="pt-5">
            <div class="grid grid-cols-1 gap-6 xl:grid-cols-2">
                <div class="grid gap-6 xl:grid-flow-row">
                    <div class="panel overflow-hidden">
                        <div class="flex items-center justify-between">
                            <div>
                                <div class="text-lg font-bold">Previous Statement</div>
                                <div class="text-success">Paid on June 27, 2022</div>
                            </div>
                            <div x-data="dropdown" @click.outside="open = false" class="dropdown">
                                <a href="javascript:;" @click="toggle">
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                                        xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 opacity-70 hover:opacity-80">
                                        <circle cx="5" cy="12" r="2" stroke="currentColor" stroke-width="1.5"></circle>
                                        <circle opacity="0.5" cx="12" cy="12" r="2" stroke="currentColor"
                                            stroke-width="1.5"></circle>
                                        <circle cx="19" cy="12" r="2" stroke="currentColor" stroke-width="1.5"></circle>
                                    </svg>
                                </a>
                                <ul x-show="open" x-transition="" x-transition.duration.300ms=""
                                    class="ltr:right-0 rtl:left-0" style="display: none;">
                                    <li><a href="javascript:;" @click="toggle">View Report</a></li>
                                    <li><a href="javascript:;" @click="toggle">Edit Report</a></li>
                                </ul>
                            </div>
                        </div>
                        <div class="relative mt-10">
                            <div class="absolute -bottom-12 h-24 w-24 ltr:-right-12 rtl:-left-12">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                                    xmlns="http://www.w3.org/2000/svg" class="h-full w-full text-success opacity-20">
                                    <circle opacity="0.5" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="1.5">
                                    </circle>
                                    <path d="M8.5 12.5L10.5 14.5L15.5 9.5" stroke="currentColor" stroke-width="1.5"
                                        stroke-linecap="round" stroke-linejoin="round"></path>
                                </svg>
                            </div>
                            <div class="grid grid-cols-2 gap-6 md:grid-cols-3">
                                <div>
                                    <div class="text-primary">Card Limit</div>
                                    <div class="mt-2 text-2xl font-semibold">$50,000.00</div>
                                </div>
                                <div>
                                    <div class="text-primary">Spent</div>
                                    <div class="mt-2 text-2xl font-semibold">$15,000.00</div>
                                </div>
                                <div>
                                    <div class="text-primary">Minimum</div>
                                    <div class="mt-2 text-2xl font-semibold">$2,500.00</div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="panel overflow-hidden">
                        <div class="flex items-center justify-between">
                            <div>
                                <div class="text-lg font-bold">Current Statement</div>
                                <div class="text-danger">Must be paid before July 27, 2022</div>
                            </div>
                            <div x-data="dropdown" @click.outside="open = false" class="dropdown">
                                <a href="javascript:;" @click="toggle">
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                                        xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 opacity-70 hover:opacity-80">
                                        <circle cx="5" cy="12" r="2" stroke="currentColor" stroke-width="1.5"></circle>
                                        <circle opacity="0.5" cx="12" cy="12" r="2" stroke="currentColor"
                                            stroke-width="1.5"></circle>
                                        <circle cx="19" cy="12" r="2" stroke="currentColor" stroke-width="1.5"></circle>
                                    </svg>
                                </a>
                                <ul x-show="open" x-transition="" x-transition.duration.300ms=""
                                    class="ltr:right-0 rtl:left-0" style="display: none;">
                                    <li><a href="javascript:;" @click="toggle">View Report</a></li>
                                    <li><a href="javascript:;" @click="toggle">Edit Report</a></li>
                                </ul>
                            </div>
                        </div>
                        <div class="relative mt-10">
                            <div class="absolute -bottom-12 h-24 w-24 ltr:-right-12 rtl:-left-12">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                                    xmlns="http://www.w3.org/2000/svg" class="h-full w-24 text-danger opacity-20">
                                    <circle opacity="0.5" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="1.5">
                                    </circle>
                                    <path d="M12 7V13" stroke="currentColor" stroke-width="1.5" stroke-linecap="round">
                                    </path>
                                    <circle cx="12" cy="16" r="1" fill="currentColor"></circle>
                                </svg>
                            </div>

                            <div class="grid grid-cols-2 gap-6 md:grid-cols-3">
                                <div>
                                    <div class="text-primary">Card Limit</div>
                                    <div class="mt-2 text-2xl font-semibold">$50,000.00</div>
                                </div>
                                <div>
                                    <div class="text-primary">Spent</div>
                                    <div class="mt-2 text-2xl font-semibold">$30,500.00</div>
                                </div>
                                <div>
                                    <div class="text-primary">Minimum</div>
                                    <div class="mt-2 text-2xl font-semibold">$8,000.00</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="panel">
                    <div class="mb-5 text-lg font-bold">Recent Transactions</div>
                    <div class="table-responsive">
                        <table>
                            <thead>
                                <tr>
                                    <th class="ltr:rounded-l-md rtl:rounded-r-md">ID</th>
                                    <th>DATE</th>
                                    <th>NAME</th>
                                    <th>AMOUNT</th>
                                    <th class="text-center ltr:rounded-r-md rtl:rounded-l-md">STATUS</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="font-semibold">#01</td>
                                    <td class="whitespace-nowrap">Oct 08, 2021</td>
                                    <td class="whitespace-nowrap">Eric Page</td>
                                    <td>$1,358.75</td>
                                    <td class="text-center">
                                        <span
                                            class="badge rounded-full bg-success/20 text-success hover:top-0">Completed</span>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="font-semibold">#02</td>
                                    <td class="whitespace-nowrap">Dec 18, 2021</td>
                                    <td class="whitespace-nowrap">Nita Parr</td>
                                    <td>-$1,042.82</td>
                                    <td class="text-center">
                                        <span class="badge rounded-full bg-info/20 text-info hover:top-0">In Process</span>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="font-semibold">#03</td>
                                    <td class="whitespace-nowrap">Dec 25, 2021</td>
                                    <td class="whitespace-nowrap">Carl Bell</td>
                                    <td>$1,828.16</td>
                                    <td class="text-center">
                                        <span class="badge rounded-full bg-danger/20 text-danger hover:top-0">Pending</span>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="font-semibold">#04</td>
                                    <td class="whitespace-nowrap">Nov 29, 2021</td>
                                    <td class="whitespace-nowrap">Dan Hart</td>
                                    <td>$1,647.55</td>
                                    <td class="text-center">
                                        <span
                                            class="badge rounded-full bg-success/20 text-success hover:top-0">Completed</span>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="font-semibold">#05</td>
                                    <td class="whitespace-nowrap">Nov 24, 2021</td>
                                    <td class="whitespace-nowrap">Jake Ross</td>
                                    <td>$927.43</td>
                                    <td class="text-center">
                                        <span
                                            class="badge rounded-full bg-success/20 text-success hover:top-0">Completed</span>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="font-semibold">#06</td>
                                    <td class="whitespace-nowrap">Jan 26, 2022</td>
                                    <td class="whitespace-nowrap">Anna Bell</td>
                                    <td>$250.00</td>
                                    <td class="text-center">
                                        <span class="badge rounded-full bg-info/20 text-info hover:top-0">In Process</span>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>


    <script>
        document.addEventListener('alpine:init', () => {

            Alpine.data('revenueChart', () => ({
                chart: null,
                init() {
                    this.chart = new ApexCharts(this.$refs.revenueChart, this.chartOptions);
                    this.chart.render();

                    fetch('/admin/booking/sunworld-booking-quantity')
                        .then(res => res.json())
                        .then(data => {
                            // gom nhóm nếu cần
                            const grouped = data.reduce((acc, cur) => {
                                acc[cur.date] = (acc[cur.date] || 0) + cur.quantity;
                                return acc;
                            }, {});

                            const categories = Object.keys(grouped);
                            const seriesData = Object.values(grouped);

                            this.chart.updateOptions({
                                xaxis: { type: 'category', categories },
                                series: [{ name: 'Tickets Sold', data: seriesData }]
                            });
                        });
                },
                get chartOptions() {
                    return {
                        chart: { type: 'bar', height: 325, toolbar: { show: false } },
                        series: [{ name: 'Tickets Sold', data: [] }],
                        xaxis: { categories: [] },
                        colors: ['#4361ee'],
                        dataLabels: { enabled: false },
                        plotOptions: { bar: { borderRadius: 4, horizontal: false } },
                        tooltip: { theme: 'light' },
                        grid: { borderColor: '#e0e6ed' }
                    };
                }
            }));


            Alpine.data('salesByCategoryChart', () => ({
                chart: null,
                init() {
                    this.chart = new ApexCharts(this.$refs.salesByCategory, this.chartOptions);
                    this.chart.render();

                    fetch('/admin/booking/sales-by-category')
                        .then(res => res.json())
                        .then(data => {
                            const categories = data.map(item => item.category);
                            const quantities = data.map(item => item.quantity);

                            this.chart.updateOptions({
                                xaxis: { categories },
                                series: [{ name: 'Tickets Sold', data: quantities }]
                            });
                        });
                },
                get chartOptions() {
                    return {
                        chart: { type: 'bar', height: 353, toolbar: { show: false } },
                        series: [{ name: 'Tickets Sold', data: [] }],
                        xaxis: { categories: [] },
                        colors: ['#008FFB'],
                        dataLabels: { enabled: false },
                        plotOptions: { bar: { borderRadius: 4, horizontal: false } },
                        tooltip: { theme: 'light' },
                        grid: { borderColor: '#e0e6ed' }
                    };
                }
            }));

        });
    </script>

    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('comboChart', () => ({
                chart: null,
                init() {
                    this.chart = new ApexCharts(this.$refs.chart, this.chartOptions);
                    this.chart.render();

                    fetch('/bus-sales-summary')
                        .then(res => res.json())
                        .then(data => {
                            if (!data || !data.length) {
                                console.error('No data received for comboChart');
                                return;
                            }
                            console.log('ComboChart data:', data);

                            const categories = data.map(d => d.date);
                            const totalTicketsSeries = data.map(d => d.totalTickets);

                            const allRoutes = [...new Set(data.flatMap(d => Object.keys(d.routes)))];
                            const routesSeries = allRoutes.map(routeName => ({
                                name: routeName,
                                type: 'line',
                                data: data.map(d => d.routes[routeName] || 0)
                            }));

                            this.chart.updateOptions({
                                xaxis: {
                                    categories,
                                    labels: { rotate: -45 } // dễ nhìn hơn nếu nhiều ngày
                                },
                                series: [
                                    {
                                        name: 'Tổng vé bán',
                                        type: 'bar',
                                        data: totalTicketsSeries
                                    },
                                    ...routesSeries
                                ]
                            });
                        })
                        .catch(err => console.error('Fetch error:', err));
                },
                get chartOptions() {
                    return {
                        chart: { height: 400, type: 'line', stacked: false, toolbar: { show: true } },
                        stroke: { width: [0, 4, 4] },
                        plotOptions: { bar: { columnWidth: '50%' } },
                        fill: { opacity: [0.85, 0.25, 1] },
                        labels: [],
                        markers: { size: 0 },
                        legend: { show: true, position: 'top' },
                        xaxis: { categories: [], labels: { rotate: 0 } },
                        yaxis: [
                            {
                                title: { text: 'Tổng vé' },
                                min: 0
                            },
                            {
                                opposite: true,
                                title: { text: 'Vé theo tuyến' }
                            }
                        ],
                        series: []
                    };
                }
            }));
        });
    </script>

    <script>
        function summaryChart() {
            return {
                summaries: [
                    {
                        name: 'Income',
                        value: 92600,
                        max: 100000,
                        iconBg: 'bg-secondary-light dark:bg-secondary',
                        barGradient: 'bg-gradient-to-r from-[#7579ff] to-[#b224ef]',
                        iconSvg: `<svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                          <path d="M3.74157 18.5545C4.94119 20 7.17389 20 11.6393 20H12.3605C16.8259 20 19.0586 20 20.2582 18.5545M3.74157 18.5545C2.54194 17.1091 2.9534 14.9146 3.77633 10.5257C4.36155 7.40452 4.65416 5.84393 5.76506 4.92196M3.74157 18.5545C3.74156 18.5545 3.74157 18.5545 3.74157 18.5545ZM20.2582 18.5545C21.4578 17.1091 21.0464 14.9146 20.2235 10.5257C19.6382 7.40452 19.3456 5.84393 18.2347 4.92196M20.2582 18.5545C20.2582 18.5545 20.2582 18.5545 20.2582 18.5545ZM18.2347 4.92196C17.1238 4 15.5361 4 12.3605 4H11.6393C8.46374 4 6.87596 4 5.76506 4.92196M18.2347 4.92196C18.2347 4.92196 18.2347 4.92196 18.2347 4.92196ZM5.76506 4.92196C5.76506 4.92196 5.76506 4.92196 5.76506 4.92196Z" stroke="currentColor" stroke-width="1.5"></path>
                                          <path opacity="0.5" d="M9.1709 8C9.58273 9.16519 10.694 10 12.0002 10C13.3064 10 14.4177 9.16519 14.8295 8" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"></path>
                                        </svg>`,
                        get percent() {
                            return (this.value / this.max) * 100;
                        },
                        get valueFormatted() {
                            return `$${this.value.toLocaleString()}`;
                        }
                    },
                    {
                        name: 'Profit',
                        value: 37515,
                        max: 60000,
                        iconBg: 'bg-success-light dark:bg-success',
                        barGradient: 'bg-gradient-to-r from-[#3cba92] to-[#0ba360]',
                        iconSvg: `<svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                          <path d="M4.72848 16.1369C3.18295 14.5914 2.41018 13.8186 2.12264 12.816C1.83509 11.8134 2.08083 10.7485 2.57231 8.61875L2.85574 7.39057C3.26922 5.59881 3.47597 4.70292 4.08944 4.08944C4.70292 3.47597 5.59881 3.26922 7.39057 2.85574L8.61875 2.57231C10.7485 2.08083 11.8134 1.83509 12.816 2.12264C13.8186 2.41018 14.5914 3.18295 16.1369 4.72848L17.9665 6.55812C20.6555 9.24711 22 10.5916 22 12.2623C22 13.933 20.6555 15.2775 17.9665 17.9665C15.2775 20.6555 13.933 22 12.2623 22C10.5916 22 9.24711 20.6555 6.55812 17.9665L4.72848 16.1369Z" stroke="currentColor" stroke-width="1.5"></path>
                                          <circle opacity="0.5" cx="8.60699" cy="8.87891" r="2" transform="rotate(-45 8.60699 8.87891)" stroke="currentColor" stroke-width="1.5"></circle>
                                          <path opacity="0.5" d="M11.5417 18.5L18.5208 11.5208" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"></path>
                                        </svg>`,
                        get percent() {
                            return (this.value / this.max) * 100;
                        },
                        get valueFormatted() {
                            return `$${this.value.toLocaleString()}`;
                        }
                    },
                    {
                        name: 'Expenses',
                        value: 55085,
                        max: 70000,
                        iconBg: 'bg-warning-light dark:bg-warning',
                        barGradient: 'bg-gradient-to-r from-[#f09819] to-[#ff5858]',
                        iconSvg: `<svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                          <path d="M2 12C2 8.22876 2 6.34315 3.17157 5.17157C4.34315 4 6.22876 4 10 4H14C17.7712 4 19.6569 4 20.8284 5.17157C22 6.34315 22 8.22876 22 12C22 15.7712 22 17.6569 20.8284 18.8284C19.6569 20 17.7712 20 14 20H10C6.22876 20 4.34315 20 3.17157 18.8284C2 17.6569 2 15.7712 2 12Z" stroke="currentColor" stroke-width="1.5"></path>
                                          <path opacity="0.5" d="M10 16H6" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"></path>
                                          <path opacity="0.5" d="M14 16H12.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"></path>
                                          <path opacity="0.5" d="M2 10L22 10" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"></path>
                                        </svg>`,
                        get percent() {
                            return (this.value / this.max) * 100;
                        },
                        get valueFormatted() {
                            return `$${this.value.toLocaleString()}`;
                        }
                    }
                ],
                init() {

                }
            }
        }
    </script>


<script>
    const busCtx = document.getElementById('busChart').getContext('2d');
    const busChart = new Chart(busCtx, {
        type: 'bar',
        data: {
            labels: ['Đã thanh toán', 'Chờ thanh toán', 'Hoàn tiền', 'Đã hủy', 'Hết hạn'],
            datasets: [{
                label: 'Số lượng đơn (Bus)',
                data: [
                    {{ (int) $busStats['paid'] }},
                    {{ (int) $busStats['unpaid'] }},
                    {{ (int) $busStats['refund'] }},
                    {{ (int) $busStats['canceled'] }},
                    {{ (int) $busStats['expired'] }}
                ],
                backgroundColor: ['#4caf50', '#ff9800', '#00bcd4', '#f44336', '#9e9e9e'],
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1,
                        precision: 0,
                        callback: function(value) {
                            return Number.isInteger(value) ? value : '';
                        }
                    }
                }
            }
        }
    });

    const sunCtx = document.getElementById('sunChart').getContext('2d');
    const sunChart = new Chart(sunCtx, {
        type: 'bar',
        data: {
            labels: ['Đã thanh toán', 'Chờ thanh toán', 'Hoàn tiền', 'Đã hủy', 'Hết hạn'],
            datasets: [{
                label: 'Số lượng đơn (Sunworld)',
                data: [
                    {{ (int) $sunStats['paid'] }},
                    {{ (int) $sunStats['unpaid'] }},
                    {{ (int) $sunStats['refund'] }},
                    {{ (int) $sunStats['canceled'] }},
                    
                ],
                backgroundColor: ['#2196f3', '#ff9800', '#00bcd4', '#f44336', '#9e9e9e'],
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1,
                        precision: 0,
                        callback: function(value) {
                            return Number.isInteger(value) ? value : '';
                        }
                    }
                }
            }
        }
    });
</script>




    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>

@endsection