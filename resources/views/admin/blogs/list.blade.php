@extends('admin.layout')

@section('content')
<meta name="csrf-token" content="{{ csrf_token() }}" />

<!-- start page title -->
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">Blogs</h4>

            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="javascript: void(0);">Content Management</a></li>
                    <li class="breadcrumb-item active">Blogs</li>
                </ol>
            </div>

        </div>
    </div>
</div>
<!-- end page title -->


<div class="card">
    <div class="card-body">
        <div class="row g-2">
            <div class="col-sm-4">
            </div>
            <div class="col-sm-auto ms-auto">
                <div class="list-grid-nav gap-1">
                    <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addmembers"><i class="ri-add-fill me-1 align-bottom"></i> Add Blog</button>
                </div>
            </div>
            <!--end col-->
        </div>
        <!--end row-->
    </div>
</div>

<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title mb-0">Blogs</h4>
            </div><!-- end card header -->

            <div class="card-body">
                <div id="customerList">
                    <div class="row g-4 mb-3">

                        <div class="col-sm">
                            <div class="d-flex justify-content-sm-end">
                                <div class="search-box ms-2">
                                    <input type="text" class="form-control search" placeholder="Search...">
                                    <i class="ri-search-line search-icon"></i>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="table-responsive table-card mt-3 mb-1">
                        @php if (!empty($blogs)) { @endphp
                            <table class="table align-middle table-nowrap" id="customerTable">
                                <thead class="table-light">
                                    <tr>
                                        <th class="sort">S. No.</th>
                                        <th class="sort" data-sort="customer_name">Image</th>
                                        <th class="sort" data-sort="customer_name">Url</th>
                                        <th class="sort" data-sort="email">Author Name</th>
                                        <th class="sort" data-sort="email">Role</th>

                                        <th class="sort" data-sort="email">Title</th>
                                        <th class="sort" data-sort="email">Description</th>
                                        <th class="sort" data-sort="email">Published Date</th>
                                        <th class="sort" data-sort="email">Key Words</th>
                                       
                                       
                                       
                                       
                                        <th class="sort" data-sort="action">Action</th>
                                    </tr>
                                </thead>
                                <tbody class="list form-check-all">
                                    @php $i = 0; foreach ($blogs as $value) { $i++; @endphp
                                        <tr>
                                            <td><?= $i ?></td>
                                            <td class="customer_name">
                                                @php if(!empty($value->image)) { @endphp
                                                    <a href="{{asset('uploads/blog/'.$value->image)}}" target="_blank">
                                                        <img src="{{asset('uploads/blog/'.$value->image)}}" style="width: 100px;">
                                                    </a>
                                                @php } @endphp
                                            </td>
                                            <a href=""><td class="email"  style="cursor: pointer;" title="click to copy" onclick="copyToClipboard('{{ url('blog/details/'.$value->slug) }}')">{{ url('blog/details/'.$value->slug) }}</td></a>
                                            <td class="email">{{ $value->author_name ?? '' }}</td>
                                            <td class="email">{{ $value->role ?? '' }}</td>




                                            <td class="email">{{ substr($value->heading, 0,10) ?? '' }}</td>
                                            <td class="email">{{ substr($value->description, 0,20) ?? '' }}</td>
                                            <td class="email">{{ $value->published_date ?? '' }}</td>
                                            <td class="email">{{ $value->Key_words ?? '' }}</td>

                                            <td>
                                                <button type="button" class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#editmodal" onclick="showeditmodulediv(<?= $value->id ?>)"><i class="ri-edit-box-line"></i></button>
                                                @if ($value->flag == 1)
                                                    <button class="btn btn-sm btn-success" data-bs-target="#deletepopup" data-bs-toggle="modal" onclick="deletepopup(<?= $value->id ?>,'blogs','activate')"><i class="ri-checkbox-circle-line"></i></button>
                                                @else
                                                    <button class="btn btn-sm btn-danger" data-bs-target="#deletepopup" data-bs-toggle="modal" onclick="deletepopup(<?= $value->id ?>,'blogs','deactivate')"><i class="ri-alert-line"></i></button>
                                                @endif
                                                <button class="btn btn-sm btn-danger remove-item-btn" data-bs-target="#deletepopup" data-bs-toggle="modal" onclick="deletepopup(<?= $value->id ?>,'blogs','delete2')"><i class="ri-delete-bin-line"></i></button>
                                            </td>
                                        </tr>
                                    @php } @endphp
                                </tbody>
                            </table>

                            <div class="d-flex justify-content-end">
                                <div class="pagination-wrap hstack gap-2">
                                    <a class="page-item pagination-prev disabled" href="#">
                                        Previous
                                    </a>
                                    <ul class="pagination listjs-pagination mb-0"></ul>
                                    <a class="page-item pagination-next" href="#">
                                        Next
                                    </a>
                                </div>
                            </div>

                        @php } else { @endphp
                            <div class="noresult">
                                <div class="text-center">
                                    <lord-icon src="https://cdn.lordicon.com/msoeawqm.json" trigger="loop" colors="primary:#121331,secondary:#08a88a" style="width:75px;height:75px"></lord-icon>
                                    <h5 class="mt-2">Sorry! No Result Found</h5>
                                </div>
                            </div>
                        @php } @endphp
                    </div>


                </div>
            </div><!-- end card -->
        </div>
        <!-- end col -->
    </div>
    <!-- end col -->
</div>



<div class="modal fade" id="addmembers" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg" style="min-width: 75%;">
        <div class="modal-content">
            <div class="modal-header bg-soft-info p-3">
                <h5 class="modal-title" id="myModalLabel">Add New Blog</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form method="POST" id="addblog">
                    @csrf()
                    <div class="row">
                        <div class="col-lg-6">
                            <div class="mb-3">
                                <label class="form-label" for="steparrow-gen-info-email-input">Title</label>
                                <input type="text" class="form-control" name="title" id="title" onkeyup="changeslug(this.value)" onkeydown="changeslug(this.value)" placeholder="Enter Title">
                            </div>
                            <div class="error" id="title_error"></div>
                        </div>
                        <div class="col-lg-6">
                            <div class="mb-3">
                                <label class="form-label" for="steparrow-gen-info-email-input">Slug</label>
                                <input type="text" class="form-control slug" name="slug" id="slug" placeholder="Enter Slug">
                            </div>
                            <div class="error" id="slug_error"></div>
                        </div>
                        <div class="col-lg-6">
                            <div class="mb-3">
                                <label for="teammembersName" class="form-label"> Image<span class="error">*</span></label>
                                <input type="file" class="form-control" name="blog_image" id="blog_image">
                            </div>
                            <div class="error" id="blog_image_error"></div>
                        </div>
                        <div class="col-lg-6">
                            <div class="mb-3">
                                <label for="teammembersName" class="form-label">Key Words   <span class="error">Write Separated value Using Comma ( , )</span></label>
                                <input type="text" class="form-control" name="Key_words" id="Key_words">
                            </div>
                            <div class="error" id="Key_words_error"></div>
                        </div>

                        <div class="col-lg-4">
                            <div class="mb-3">
                                <label for="teammembersName" class="form-label">Author Name<span class="error">*</span></label>
                                <input type="text" class="form-control" name="author_name" id="author_name">
                            </div>
                            <div class="error" id="author_name_error"></div>
                        </div>
                        <div class="col-lg-4">
                            <div class="mb-3">
                                <label for="teammembersName" class="form-label">Meta Title <span class="error">*</span></label>
                                <input type="text" class="form-control" name="page_title" id="page_title">
                            </div>
                            <div class="error" id="page_title_error"></div>
                        </div>
                        <div class="col-lg-4">
                            <div class="mb-3">
                                <label for="teammembersName" class="form-label">Meta Description<span class="error">*</span></label>
                                <input type="text" class="form-control" name="meta_desc" id="meta_desc">
                            </div>
                            <div class="error" id="meta_desc_error"></div>
                        </div>
                        <div class="col-lg-4">
                            <div class="mb-3">
                                <label for="teammembersName" class="form-label">Role<span class="error">*</span></label>
                                <input type="text" class="form-control" name="role" id="role">
                            </div>
                            <div class="error" id="role_error"></div>
                        </div>

                        <div class="col-lg-4">
                            <div class="mb-3">
                                <label for="teammembersName" class="form-label">Published Date<span class="error">*</span></label>
                                <input type="date" class="form-control" name="published_date" id="published_date">
                            </div>
                            <div class="error" id="role_error"></div>
                        </div>
                        

                        

                        <div class="col-lg-12">
                            <div class="mb-3">
                                <label class="form-label" for="steparrow-gen-info-email-input">Description</label>
                                <textarea name="blog_desc" class="blog_desc" class="form-control" id="editor3" placeholder="Enter Blog Description"></textarea>
                            </div>
                        </div>
                    </div>

                    <!-- <div class="row" style="margin-top: 20px;">
                        <div class="col-md-12" style="text-align: center;">
                            <h5><b>SEO Tags</b></h5>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-lg-6">
                            <label for="website-field" class="form-label">Page Title</label>
                            <input type="text" id="page_title" name="page_title" class="form-control" placeholder="Enter Page Title" />
                        </div>
                        <div class="col-lg-6">
                            <label for="website-field" class="form-label">Meta Key</label>
                            <input type="text" id="meta_key" name="meta_key" class="form-control" placeholder="Enter Meta Key" />
                        </div>
                    </div>

                    <div class="row" style="margin-top: 10px;">
                        <div class="col-lg-12">
                            <label for="website-field" class="form-label">Meta Description</label>
                            <textarea class="form-control" name="meta_desc" id="meta_desc"></textarea>
                        </div>
                    </div>
                    <div class="row" style="margin-top: 10px;">
                        <div class="col-lg-12">
                            <label for="website-field" class="form-label">Meta Tags</label>
                            <textarea class="form-control" name="meta_tags" id="meta_tags"></textarea>
                            <span style="font-size: 10px;">Enter Keywords with comma seperated value</span>
                        </div>
                    </div> -->


                    <script src="https://cdn.ckeditor.com/4.16.2/standard-all/ckeditor.js"></script>
                    <script>
                        CKEDITOR.replace('editor3');
                    </script>

                    <div class="row">
                        <div class="col-lg-12">
                            <span class="hstackloader"></span>
                            <div class="hstack gap-2 justify-content-end">
                                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
                                <button type="submit" class="btn btn-success">Add Blog</button>
                            </div>
                        </div>
                    </div>

                </form>
            </div>
        </div>
        <!--end modal-content-->
    </div>
    <!--end modal-dialog-->
</div>


<div class="modal fade" id="editmodal" tabindex="-1" aria-labelledby="exampleModalgridLabel" aria-modal="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-soft-info p-3">
                <h5 class="modal-title" id="myModalLabel">Edit Blog</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form method="POST" id="editblogdetails">
                    @csrf()
                    <div id="editstaffdiv"></div>

                    <div class="row">
                        <div class="col-lg-12">
                            <span class="hstackloader"></span>
                            <div class="hstack gap-2 justify-content-end">
                                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
                                <button type="submit" class="btn btn-success">Edit Blog</button>
                            </div>
                        </div>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>

@include('admin.deactivate')

<script src="https://cdn.ckeditor.com/4.16.2/standard-all/ckeditor.js"></script>
<script>
    CKEDITOR.replace('editor1', {
            extraPlugins: 'link,image',
            toolbar: [
                { name: 'document', items: ['Source', '-', 'Save', 'NewPage', 'ExportPdf', 'Preview', 'Print', '-', 'Templates'] },
                { name: 'clipboard', items: ['Cut', 'Copy', 'Paste', 'PasteText', 'PasteFromWord', '-', 'Undo', 'Redo'] },
                { name: 'editing', items: ['Find', 'Replace', '-', 'SelectAll', '-', 'Scayt'] },
                '/',
                { name: 'basicstyles', items: ['Bold', 'Italic', 'Underline', 'Strike', 'Subscript', 'Superscript', '-', 'RemoveFormat'] },
                { name: 'paragraph', items: ['NumberedList', 'BulletedList', '-', 'Outdent', 'Indent', '-', 'Blockquote', 'CreateDiv', '-', 'JustifyLeft', 'JustifyCenter', 'JustifyRight', 'JustifyBlock', '-', 'BidiLtr', 'BidiRtl', 'Language'] },
                { name: 'links', items: ['Link', 'Unlink', 'Anchor'] },
                { name: 'insert', items: ['Image', 'Flash', 'Table', 'HorizontalRule', 'Smiley', 'SpecialChar', 'PageBreak', 'Iframe'] },
                '/',
                { name: 'styles', items: ['Styles', 'Format', 'Font', 'FontSize'] },
                { name: 'colors', items: ['TextColor', 'BGColor'] },
                { name: 'tools', items: ['Maximize', 'ShowBlocks'] }
            ]
        });
</script>

<script>
    //  add modal
    $(document).on('submit', '#addblog', function(ev) {
        $('.error').html('');

        ev.preventDefault(); // Prevent browers default submit.
        var formData = new FormData(this);
        var error = false;

        if (error == false) {
            $.ajax({
                url: "{{ url('admin/blogs/savedata') }} ",
                type: 'post',
                data: formData,
                cache: false,
                contentType: false,
                processData: false,
                beforeSend: function() {
                    $(".hstackloader").html('<lord-icon src="https://cdn.lordicon.com/dpinvufc.json" trigger="loop" colors="primary:#4bb543,secondary:#4bb543" style="width:50px;"> </lord-icon>');
                    $(".hstack").css('display', 'none');
                    $(".error").text('');
                },
                success: function(result) {
                    if (result.code == 200) {
                        swal(result.message, ' ', 'success');
                        reloadpage();
                    } else {
                        $.each(result.message, function(prefix, val) {
                            $('#' + prefix + '_error').text(val[0]);
                        });
                        swal(result.message, ' ', 'error');
                    }
                },
                error: function(xhr) {
                    $(".hstack").css('display', 'flex');
                },
                complete: function() {
                    $(".hstack").css('display', 'flex');
                    $(".hstackloader").text('');
                },
            })
        }
    })


    function changeslug(str) {
        $(".slug").val(str.replace(/[^a-z0-9\s]/gi, '').replace(/[_\s]/g, '-').toLowerCase());
    }


    function showeditmodulediv(id) {
        $.ajax({
            url: "{{url('admin/blogs/geteditdetails')}}" + '/' + id,
            type: 'GET',
            cache: true,
            contentType: false,
            processData: false,
            success: function(result) {
                $("#editstaffdiv").html(result);
            },
        })
    }


    $(document).on('submit', '#editblogdetails', function(ev) {
        $('.error').html('');

        ev.preventDefault(); // Prevent browers default submit.
        var formData = new FormData(this);
        var error = false;

        if (error == false) {
            $.ajax({
                url: "{{ url('admin/blogs/update') }} ",
                type: 'post',
                data: formData,
                cache: false,
                contentType: false,
                processData: false,
                beforeSend: function() {
                    $(".hstackloader").html('<lord-icon src="https://cdn.lordicon.com/dpinvufc.json" trigger="loop" colors="primary:#4bb543,secondary:#4bb543" style="width:50px;"> </lord-icon>');
                    $(".hstack").css('display', 'none');
                    $(".error").text('');
                },
                success: function(result) {
                    if (result.code == 200) {
                        swal(result.message, ' ', 'success');
                        reloadpage();
                    } else {
                        $.each(result.message, function(prefix, val) {
                            $('#' + prefix + '_error2').text(val[0]);
                        });
                        swal(result.message, ' ', 'error');
                    }
                },
                error: function(xhr) {
                    $(".hstack").css('display', 'flex');
                },
                complete: function() {
                    $(".hstack").css('display', 'flex');
                    $(".hstackloader").text('');
                },
            })
        }
    })


    // $(document).on('submit', '#deletedata', function(ev) {
    //     ev.preventDefault();
    //     var formData = new FormData(this);
        function deletedata(id) {
            $.ajax({
                url: "{{ url('admin/blog/delete')}}" + '/' + id,
                type: 'GET',
                cache: true,
                contentType: false,
                processData: false,
                success: function(result) {
                    if (result.code == 200) {
                        swal(result.message, ' ', 'success');
                        reloadpage();
                    } else {
                        swal(result.message, ' ', 'error');
                    }
                },
            })
        }

    function copyToClipboard(text) {
    // Create a temporary textarea element
    const textarea = document.createElement('textarea');

    // Set the value of the textarea to the specified text
    textarea.value = text;

    // Append the textarea to the document
    document.body.appendChild(textarea);

    // Select the text in the textarea
    textarea.select();

    // Execute the copy command
    document.execCommand('copy');

    // Remove the textarea from the document
    document.body.removeChild(textarea);

    // You can optionally provide feedback to the user, for example:
    alert('URL copied to clipboard: ' + text);
}

</script>


@endsection()