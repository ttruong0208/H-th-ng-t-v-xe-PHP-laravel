    @extends('admin.layouts.app')
    @section('contents')
    <div class="container my-5">    
        <div class="mb-6 flex flex-wrap gap-4 ">
            <button type="button" class="btn bg-black text-white gap-2" onclick="window.history.back();"><i class="fa-solid fa-right-from-bracket"></i> Quay về</button>
        </div>
        <div class="mb-6 flex flex-wrap items-center justify-center gap-4 lg:justify-end">
            <button type="button" class="btn btn-primary gap-2" @click="print">
                <svg width="24" height="24" viewbox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5">
                    <path d="M6 17.9827C4.44655 17.9359 3.51998 17.7626 2.87868 17.1213C2 16.2426 2 14.8284 2 12C2 9.17157 2 7.75736 2.87868 6.87868C3.75736 6 5.17157 6 8 6H16C18.8284 6 20.2426 6 21.1213 6.87868C22 7.75736 22 9.17157 22 12C22 14.8284 22 16.2426 21.1213 17.1213C20.48 17.7626 19.5535 17.9359 18 17.9827" stroke="currentColor" stroke-width="1.5"></path>
                    <path opacity="0.5" d="M9 10H6" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"></path>
                    <path d="M19 14L5 14" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"></path>
                    <path d="M18 14V16C18 18.8284 18 20.2426 17.1213 21.1213C16.2426 22 14.8284 22 12 22C9.17157 22 7.75736 22 6.87868 21.1213C6 20.2426 6 18.8284 6 16V14" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"></path>
                    <path opacity="0.5" d="M17.9827 6C17.9359 4.44655 17.7626 3.51998 17.1213 2.87868C16.2427 2 14.8284 2 12 2C9.17158 2 7.75737 2 6.87869 2.87868C6.23739 3.51998 6.06414 4.44655 6.01733 6" stroke="currentColor" stroke-width="1.5"></path>
                    <circle opacity="0.5" cx="17" cy="10" r="1" fill="currentColor"></circle>
                    <path opacity="0.5" d="M15 16.5H9" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"></path>
                    <path opacity="0.5" d="M13 19H9" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"></path>
                </svg>
                In thông tin vé
            </button>

            <button type="button" class="btn btn-success gap-2">
                <svg width="24" height="24" viewbox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5">
                    <path opacity="0.5" d="M17 9.00195C19.175 9.01406 20.3529 9.11051 21.1213 9.8789C22 10.7576 22 12.1718 22 15.0002V16.0002C22 18.8286 22 20.2429 21.1213 21.1215C20.2426 22.0002 18.8284 22.0002 16 22.0002H8C5.17157 22.0002 3.75736 22.0002 2.87868 21.1215C2 20.2429 2 18.8286 2 16.0002L2 15.0002C2 12.1718 2 10.7576 2.87868 9.87889C3.64706 9.11051 4.82497 9.01406 7 9.00195" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"></path>
                    <path d="M12 2L12 15M12 15L9 11.5M12 15L15 11.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                </svg>
                Tải xuống
            </button>
        </div>
    
        <!-- Chi tiết Booking -->
        <div class="panel">
            <div class="card mb-4 shadow">
                <div class="card-header bg-primary text-white py-4 px-3">Thông tin Đặt Vé Chuyến: <b>{{ $data['trip_name'] }}</b></div>
                <div class="flex gap-6">
                    <div class="card-body py-4 px-3">
                        <p><strong>Mã Booking:</strong> {{ $data['code'] }}</p>
                        <p><strong>Trạng thái:</strong> <b>{{ $data['description'] }}</b></p>
                        <p><strong>Điểm đi:</strong> {{ $data['from'] }}</p>
                        <p><strong>Điểm đến:</strong> {{ $data['to'] }}</p>
                        <p><strong>Số ghế:</strong> {{ $data['seats'] }}</p>
                        {{-- <p><strong>Giá cuối:</strong> {{ formatCurrency($data['final_price']) }}</p> --}}
                        <p><strong>Ngày tạo:</strong> {{ $data['created_date'] }}</p>
                        <p><strong>Ngày khởi hành:</strong> {{ $data['trip_date'] }}</p>
                    </div>
                    @if ($data['status'] == 5)
                        <div class="card-body py-4 px-3">
                            <p><strong>Tổng giá:</strong> {{ formatCurrency($data['cancelled_amount_obj']['all_fare']) }}</p>
                            <p><strong>Tất cả phụ thu:</strong> {{ formatCurrency($data['cancelled_amount_obj']['all_surcharge']) }}</p>
                            <p><strong>Tất cả giảm giá:</strong> {{ formatCurrency($data['cancelled_amount_obj']['all_discount']) }}</p>
                            <p><strong>Giá trị phiếu giảm giá:</strong> {{formatCurrency($data['cancelled_amount_obj']['coupon_value']) }}</p>
                            <p><strong>Tổng chi phí xe buýt:</strong> {{ formatCurrency($data['cancelled_amount_obj']['bus_total_cost']) }}</p>
                            <br/>
                            <p><strong>Giá cuối cùng của đại lý:</strong> {{formatCurrency($data['booking_agent_final_price']) }}</p>
                        </div>
                        <div class="card-body py-4 px-3">
                            <p><strong>Hotline:</strong> {{ $data['company_detail']['hotline'] ?? $data['bo_phone_info'] }}</p>
                        </div>
                    @else
                        <div class="card-body py-4 px-3">
                            <p><strong>Tổng giá:</strong> {{ formatCurrency($data['amount_obj']['all_fare']) }}</p>
                            <p><strong>Tất cả phụ thu:</strong> {{ formatCurrency($data['amount_obj']['all_surcharge']) }}</p>
                            <p><strong>Tất cả giảm giá:</strong> {{ formatCurrency($data['amount_obj']['all_discount']) }}</p>
                            <p><strong>Giá trị phiếu giảm giá:</strong> {{formatCurrency($data['amount_obj']['coupon_value']) }}</p>
                            <p><strong>Tổng chi phí xe buýt:</strong> {{ formatCurrency($data['amount_obj']['bus_total_cost']) }}</p>
                            <br/>
                            <p><strong>Giá cuối cùng của đại lý:</strong> {{formatCurrency($data['booking_agent_final_price']) }}</p>
                        </div>
                    @endif
                    <div class="card-body py-4 px-3">
                        <p><strong>Hotline:</strong> {{ $data['company_detail']['hotline'] ?? $data['bo_phone_info'] }}</p>
                    </div>
                </div>
            </div>
        
            <!-- Thông tin Khách hàng -->
            <div class="card mb-4 shadow">
                <div class="card-header bg-success text-white py-4 px-3">Thông tin Khách hàng</div>
                <div class="card-body py-4 px-3">
                    <p><strong>Tên:</strong> {{ $data['customer']['name'] }}</p>
                    <p><strong>Số điện thoại:</strong> {{ $data['customer']['phone'] }}</p>
                    <p><strong>Email:</strong> {{ $data['customer']['email'] }}</p>
                </div>
            </div>
        
            <!-- Danh sách Ghế -->
            <div class="card mb-4 shadow">
                <div class="card-header bg-info text-white py-4 px-3">Thông tin Vé</div>
                <div class="card-body">
                    <table class="table table-striped table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th>Mã Vé</th>
                                <th>Ghế</th>
                                <th>Trạng thái</th>
                                <th>Thời gian đón</th>
                                <th>Thời gian trả</th>
                                <th>Giá</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php $totalAmount = 0; @endphp
                            @foreach ($data['ticket']['detail_info'] as $ticket)
                                <tr>
                                    <td>{{ $ticket['id'] }}</td>
                                    <td>{{ $ticket['seat'] }}</td>
                                    <td>
                                         @php  
                                         $totalAmount = $totalAmount + $ticket['fare'];
                                         switch((int)$ticket['status']) {
                                             case 1: echo '<span class="badge bg-info">Chưa chuyển</span>'; break;
                                             case 2: echo '<span class="badge bg-success">Hoàn thành</span>'; break;
                                             case 3: echo '<span class="badge bg-dark">Đã hủy</span>'; break;
                                             case 4: echo '<span class="badge bg-warning">Đợi thanh toán</span>'; break;
                                             case 5: echo '<span class="badge bg-secondary">Hoàn vé</span>'; break;
                                             default: echo '<span class="badge bg-secondary">Unknown</span>'; break;
                                         }
                                     @endphp
                                    </td>
                                    <td>{{ $ticket['pickup_time'] }}</td>
                                    <td>{{ $ticket['drop_off_time'] }}</td>
                                    <td>{{ formatCurrency($ticket['fare']) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr class="table-light">
                                <td colspan="5" class="text-end"><strong>Tổng cộng:</strong></td>
                                <td><strong class="p-4">{{formatCurrency($totalAmount)}}</strong></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        
            <!-- Thông tin Hủy -->
            @if (!empty($data['all_tickets_cancelled']))
                <div class="card mb-4 shadow">
                    <div class="card-header bg-danger text-white py-4 px-3">Thông tin Hủy Vé</div>
                    <div class="card-body">
                        <table class="table table-bordered table-sm">
                            <thead class="table-light">
                                <tr>
                                    <th>Mã Ghế</th>
                                    <th>Ngày Hủy</th>
                                    <th>Người Hủy</th>
                                    <th>Phí Hủy</th>
                                    <th>Hoa hồng phụ thu</th>
                                    <th>Giá</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($data['all_tickets_cancelled'] as $cancel)
                                    <tr>
                                        <td>{{ $cancel['seat_code'] }}</td>
                                        <td>{{ $cancel['cancelled_date'] }}</td>
                                        <td>{{ $cancel['cancelled_user'] }}</td>
                                        <td>{{ formatCurrency($cancel['cancel_fee'] ?? 0)}}</td>
                                        <td>{{ formatCurrency($cancel['secondary_commission'] ?? 0)}}</td>
                                        <td>{{ formatCurrency($cancel['fare'])}}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr class="table-light">
                                    <td colspan="5" class="text-end"><strong>Tổng cộng:</strong></td>
                                    <td><strong class="p-4">{{formatCurrency($data['cancelled_amount_obj']['all_fare'])}}</strong></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            @endif
        </div>
    </div>
    @endsection
