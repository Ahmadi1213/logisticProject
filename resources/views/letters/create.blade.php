@extends('layout.app')

@push('styles')
<!-- <link href="{{asset('datatable/bootstrap.min.css')}}" rel="stylesheet"> -->
<!-- <link href="{{asset('datatable/dataTables.bootstrap5.min.css')}}" rel="stylesheet"> -->
@endpush

@section('content')

<div class="col-lg-12 grid-margin stretch-card">
    <div class="card">
        <div class="card-body">
            <div class="d-flex justify-content-between">
                <div class="d-flex align-items-center">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-corner-up-left icon-lg ml-2 mr-n2 text-muted d-lg-none" id="backToChatList">
                        <polyline points="9 14 4 9 9 4"></polyline>
                        <path d="M20 20v-7a4 4 0 0 0-4-4H4"></path>
                    </svg>
                    <div>
                        <h5 class="text-muted">@lang('layout.LetterCreate')</h5>
                    </div>
                </div>
                <div class="d-flex align-items-center mr-n1">
                    <!-- <button type="button" onclick="window.history.back();" class="btn btn-danger mb-1 mb-md-0">@lang('layout.Back')</button> -->
                    <button type="button" onclick="window.location.href = document.referrer + '?back=true'" class="btn btn-danger mb-1 mb-md-0">
                        @lang('layout.Back')
                    </button>
                </div>
            </div>

            <form action="{{route('letters.store')}}" method="post" enctype="multipart/form-data" id="app">
                @csrf
                <input type="hidden" name="path" value="uploads/litters">
                <div class="row">
                    <div class="col-sm-3">
                        <div class="form-group">
                            <label class="control-label">@lang('layout.Number')</label>
                            <input type="text" name="number" value="{{$number}}" class="form-control @error('number')is-invalid @enderror" placeholder="@lang('layout.Number')" value="{{ old('number') }}">
                        </div>
                        @error('number')
                        <div class="error mt-2 text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-sm-3">
                        <div class="form-group">
                            <label class="control-label">@lang('layout.LetterNumber')</label>
                            <input type="text" name="litter_number" class="form-control @error('litter_number')is-invalid @enderror" placeholder="@lang('layout.LetterNumber')" value="{{ old('litter_number') }}" autocomplete="off">
                        </div>
                        @error('litter_number')
                        <div class="error mt-2 text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-sm-6">
                        <div class="form-group">
                            <label class="control-label">@lang('layout.Type')</label>
                            <select name="type" class="form-control">
                                <option value="in">@lang('layout.In')</option>
                                <option value="out">@lang('layout.Out')</option>
                            </select>
                        </div>
                        @error('type')
                        <div class="error mt-2 text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="row">
                    <div class="col-sm-6">
                        <div class="form-group">
                            <label class="control-label">@lang('layout.Title')</label>
                            <input type="text" name="title" class="form-control @error('title')is-invalid @enderror" placeholder="@lang('layout.Title')" value="{{ old('title') }}">
                        </div>
                        @error('title')
                        <div class="error mt-2 text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-sm-6">
                        <div class="form-group">
                            <label class="control-label">@lang('layout.Description')</label>
                            <textarea name="description" class="form-control @error('description')is-invalid @enderror" placeholder="@lang('layout.Description')">{{ old('description') }}</textarea>
                        </div>
                        @error('description')
                        <div class="error mt-2 text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                </div>



                <div class="row">
                    <div class="col-sm-6">
                        <div class="form-group">
                            <label class="control-label">@lang('layout.ReferenceDepartment')</label>
                            <v-select :options="referenceDepartment" label="name" v-model="selected_reference_epartment"></v-select>
                            <input type="hidden" name="reference_department_id" :value="(selected_reference_epartment==null)?null:selected_reference_epartment.id">


                        </div>
                        @error('reference_department_id')
                        <div class="error mt-2 text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-sm-3">
                        <div class="form-group">
                            <label class="control-label">@lang('layout.Date')</label>
                            <input name="date" class="form-control date @error('date')is-invalid @enderror" value="{{ old('date') }}" autocomplete="off">
                        </div>
                        @error('date')
                        <div class="error mt-2 text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="col-sm-3">
                        <div class="form-group">
                            <label class="control-label">@lang('layout.QamaryDate')</label>
                            <input name="hijri_date" class="form-control  @error('date')is-invalid @enderror" value="{{ old('hijri_date') }}" autocomplete="off">
                        </div>
                        @error('hijri_date')
                        <div class="error mt-2 text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- <input type="file" name="file" id="file"> -->
                    <!-- <input type="file" name="file1" id="file"> -->
                    


                    <!-- <div class="col-sm-3">
                        <div class="form-group">
                            <label class="control-label">@lang('layout.File')</label>
                            <input type="file" name="file" class="form-control @error('file')is-invalid @enderror">
                        </div>
                        @error('file')
                            <div class="error mt-2 text-danger">{{ $message }}</div>
                        @enderror
                    </div> -->
                </div>
                <div class="row">
                <div class="col-sm-3">
                        <div class="form-group">
                            <div class="fileinput fileinput-new" data-provides="fileinput" style="border: 1px solid #d6caca;">
                                <div class="fileinput-new thumbnail" style="width: 150px; height: 180px;">
                                    <!-- Initially hide the image tag -->
                                    <img src="" alt="Image Preview" id="imagePreview" style="display: none;">
                                </div>
                                <div class="fileinput-preview fileinput-exists thumbnail" style="max-width: 100px; max-height: 75px; line-height: 10px;"> </div>
                                <div>
                                    <span class="btn default btn-file">
                                        <span class="fileinput-new">@lang('layout.SelectFile')</span>
                                        <span class="fileinput-exists">@lang('layout.Change')</span>
                                        <input type="hidden" value="" name=""><input type="file" name="file" id="file">
                                    </span>

                                    <a href="javascript:;" class="btn default fileinput-exists" data-dismiss="fileinput"> @lang('layout.Remove') </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>


                <!-- <div class="row">
                    <div class="col-sm-3">
                        <div class="form-group">
                            <label class="control-label">@lang('layout.Status')</label>
                            <select name="status" class="form-control @error('status')is-invalid @enderror">
                                <option value="draft" {{ old('status') == 'draft' ? 'selected' : '' }}>@lang('layout.Draft')</option>
                                <option value="sent" {{ old('status') == 'sent' ? 'selected' : '' }}>@lang('layout.Sent')</option>
                                <option value="received" {{ old('status') == 'received' ? 'selected' : '' }}>@lang('layout.Received')</option>
                            </select>
                        </div>
                        @error('status')
                            <div class="error mt-2 text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-sm-3">
                        <div class="form-group">
                            <label class="control-label">@lang('layout.AttachmentCategory')</label>
                            <v-select :options="attachmentCategories" label="name" v-model="selected_att_cat" ></v-select>
                            <input type="hidden" name="attachment_category_id" :value="(selected_att_cat==null)?null:selected_att_cat.id">

                        </div>
                        @error('attachment_category_id')
                            <div class="error mt-2 text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-sm-6">
                        <div class="form-group">
                            <label class="control-label">@lang('layout.SecondDescription')</label>
                            <textarea name="second_description" class="form-control @error('second_description')is-invalid @enderror" placeholder="@lang('layout.SecondDescription')">{{ old('second_description') }}</textarea>
                        </div>
                        @error('second_description')
                            <div class="error mt-2 text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    
                </div> -->



                <div class="row">
                    <div class="col-sm-6">
                        <button type="submit" class="btn btn-primary submit">@lang('layout.Save')</button>
                        <a href="{{ route('letters.index') }}" class="btn btn-secondary">@lang('layout.Cancel')</a>
                    </div>
                </div>
            </form>

        </div>
    </div>
</div>

@endsection

@push('scripts')

<script>
    Vue.component('v-select', VueSelect.VueSelect);

    var referenceDepartment = {!!$referenceDepartment!!}
    var attachmentCategories = {!!$attachmentCategories!!}
    new Vue({
        el: '#app',
        data: {
            selected_reference_epartment: null,
            referenceDepartment: referenceDepartment,

            attachmentCategories: attachmentCategories,
            selected_att_cat: null




        },
        mounted() {
            console.log('Mount');
        }
    })



    // setInterval(function() {
    //     var url = "{{ url('/scaned-file') }}";
    //     fetch(url)
    //         .then(response => response.json())
    //         .then(data => {
    //             if (data.length > 0) {
    //                 let filePath = data[0]; // Assuming the first file is the newest
    //                 let fileName = filePath.split('/').pop(); // Extract the filename

    //                 // Fetch the file content from the server
    //                 var url2 = "{{ url('/scaned-file') }}/" + fileName;
    //                 fetch(url2)
    //                     .then(res => res.blob()) // Get the file as a Blob
    //                     .then(blob => {
    //                         // Create a new File object with the Blob content
    //                         let fileObject = new File([blob], fileName, {
    //                             type: 'image/png'
    //                         });

    //                         // Get the image element and file input
    //                         let imagePreview = document.getElementById('imagePreview');
    //                         let inputFile = document.getElementById('file');

    //                         // Create a URL for the Blob and set it as the src of the image
    //                         let imageUrl = URL.createObjectURL(blob);
    //                         imagePreview.src = imageUrl; // Update image preview src

    //                         // Show the image preview section after it's loaded
    //                         imagePreview.style.display = 'block';

    //                         // Set the file in the file input for form submission
    //                         let dataTransfer = new DataTransfer();
    //                         dataTransfer.items.add(fileObject);
    //                         inputFile.files = dataTransfer.files;
    //                     })
    //                     .catch(error => console.error('Error fetching file:', error));
    //             }
    //         })
    //         .catch(error => console.error('Error fetching files list:', error));
    // }, 2000);




    let isFileSelected = false;  // متغیر برای ذخیره وضعیت انتخاب فایل

// این تابع را فراخوانی می‌کنیم وقتی کاربر یک فایل انتخاب می‌کند
document.getElementById('file').addEventListener('change', function() {
    isFileSelected = true;  // اگر کاربر دستی فایلی انتخاب کند، این متغیر را true می‌کنیم
});

setInterval(function() {
    if (isFileSelected) {
        return;  // اگر کاربر فایل را انتخاب کرده باشد، از انجام باقی کد جلوگیری می‌کنیم
    }

    var url = "{{ url('/scaned-file') }}";
    fetch(url)
        .then(response => response.json())
        .then(data => {
            if (data.length > 0) {
                let filePath = data[0]; // فرض می‌کنیم فایل اول جدیدترین است
                let fileName = filePath.split('/').pop(); // استخراج نام فایل

                // دریافت محتوای فایل از سرور
                var url2 = "{{ url('/scaned-file') }}/" + fileName;
                fetch(url2)
                    .then(res => res.blob()) // دریافت فایل به صورت Blob
                    .then(blob => {
                        // ایجاد یک شیء فایل از Blob
                        let fileObject = new File([blob], fileName, {
                            type: 'image/png'
                        });

                        // گرفتن المان تصویر و ورودی فایل
                        let imagePreview = document.getElementById('imagePreview');
                        let inputFile = document.getElementById('file');

                        // ایجاد URL برای Blob و قرار دادن آن به عنوان منبع تصویر
                        let imageUrl = URL.createObjectURL(blob);
                        imagePreview.src = imageUrl; // به‌روزرسانی منبع تصویر

                        // نمایش بخش پیش‌نمایش تصویر پس از بارگذاری
                        imagePreview.style.display = 'block';

                        // قرار دادن فایل در ورودی فایل برای ارسال فرم
                        let dataTransfer = new DataTransfer();
                        dataTransfer.items.add(fileObject);
                        inputFile.files = dataTransfer.files;
                    })
                    .catch(error => console.error('Error fetching file:', error));
            }
        })
        .catch(error => console.error('Error fetching files list:', error));
}, 2000);

</script>
@endpush