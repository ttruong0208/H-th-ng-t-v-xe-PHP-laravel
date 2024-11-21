@extends('admin.layouts.app')

@section('title', 'Banner')
@section('contents')
    <div class="flex flex-col gap-2.5 xl:flex-row">
        <!-- Phần bên trái-->
        <div class="panel flex-1 px-4 py-6 xl:w-2/3">
            <div class="text-lg font-semibold mb-4">Cập nhật ảnh Banner</div>
            <form action="" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="banner_name" value="{{config('apps.common.type_image.slider')}}">
                <div class="mt-3">  
                    <div class="card">
                        <div class="card-body">
                            <div class="table-responsive mb-2">
                                <table id="banner_table" class="table mb-6 table-bordered ">
                                    <thead class="thead-light text-center align-items-center">
                                        <tr>
                                            <th class="col-1">Ảnh sliders</th>
                                            <th class="col-1">Hành động</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($banners as $banner )
                                            <tr class="text-center container-banner">
                                                <td class="">
                                                    <div class="row">
                                                        <div class="col-12">
                                                            @if(!empty($banner->slide_path))
                                                                <img src="{{asset('storage/images/slider/'. optional($banner)->slide_path)}}" data-id="{{$banner->id}}" id="image_banner"  class="col-xs d-block mb-2 col-md-12 image_banner" style="width: 641px; height: 100px">
                                                            @else
                                                                <img src="https://placehold.co/700x100"  id="image_banner"  class="col-xs d-block mb-2 col-md-12 image_banner" data-id="{{$banner->id}}" style="width: 641px; height: 100px">
                                                            @endif    
                                                        </div>                                  
                                                    </div>
                                                        <div class="row">
                                                            <div class="col-xl-6 p-1" >
                                                                <div class="text-center">
                                                                    <input type="hidden" class="hidden" name="banner_id[]" value="{{$banner->id}}">
                                                                    <input type="file" name="image[]" class="hidden image_file">
                                                                    <input type="text" name="image_name[]" class="hidden image_name">
                                                                    <input type="text" name="image_delete[]" class="hidden image_delete">
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="col-xl-6 p-1" >
                                                        <div class="text-center">
                                                            <a type="submit" class="btn btn-primary waves-effect waves-light btn-sm Image_change my-2" name="btn_register_1">Thay đổi</a>
                                                            <a type="submit" class="btn btn-danger waves-effect waves-light btn-sm Delete_image my-2" id="btn_del_1" >Xóa</a>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div> 
    </div>  
@endsection
@section('scripts')
<script>
    $('tr.container-banner').each(function(){
        this_parent = $(this);
        this_parent.find('a.Image_change').click({this_parent : this_parent}, function(event){
            this_parent = event.data.this_parent;
            this_parent.find('input.image_file').click();
        })
        this_parent.find('input.image_file').change({this_parent : this_parent},function(event){
            this_parent = event.data.this_parent;            
            
            var image = this_parent.find('img.image_banner');
            
            if($(this).val()) {
                image[0].src = URL.createObjectURL(this.files[0]);
                this_parent.find('input.image_delete').val(''); 
            }else{
                this.files[0] = null;
                this_parent.find('input.image_delete').val('true'); 
                return false;
            }
            var formData = new FormData();
                formData.append('file', this.files[0]);
                formData.append('id', image.attr('data-id'));
            $.ajax({
                type: "POST",
                url: "{{route('admin.slider.update')}}",
                contentType: 'multipart/form-data',
                cache: false,
                contentType: false,
                processData: false,
                data: formData,
                dataType: 'json',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response){
                    console.log(response);
                    
                    toastr.success(response.message);
                },
                error: function(xhr) {
                    // Xử lý khi API trả về lỗi (status code không phải 200)
                    if (xhr.status === 400) {
                        // Đọc thông báo lỗi từ response
                        console.log(xhr);
                        
                        let errorMessage = xhr.responseJSON.message;
                        toastr.error(errorMessage);
                    } else {
                        toastr.error('Đang có lỗi gì đó mà chúng tui chưa xác định được!! 🤡 *hoảng hốt time');
                    }
                }
            });
        })
        this_parent.find('a.Delete_image').click({this_parent : this_parent}, function(event){
            this_parent = event.data.this_parent;
            this_parent.find('img.image_banner')[0].src = '';
            this_parent.find('input.image_file').val(''); 
            this_parent.find('input.image_delete').val('true'); 
        })
    }) 
</script>
@endsection

