<input type="hidden" name="rowid" value="{{ $blog_detail->id }}">

<div class="row">
    <div class="col-lg-6">
        <div class="mb-3">
            <label class="form-label" for="steparrow-gen-info-email-input">Title</label>
            <input type="text" class="form-control" name="title" value="{{ $blog_detail->heading ?? '' }}" id="title" onkeyup="changeslug(this.value)" onkeydown="changeslug(this.value)" placeholder="Enter Title">
        </div>
        <div class="error" id="title_error2"></div>
    </div>
    <div class="col-lg-6">
        <div class="mb-3">
            <label class="form-label" for="steparrow-gen-info-email-input">Slug</label>
            <input type="text" class="form-control slug" name="slug" id="slug" value="{{ $blog_detail->slug ?? '' }}" placeholder="Enter Slug">
        </div>
        <div class="error" id="slug_error2"></div>
    </div>
    <div class="col-lg-4">
        <div class="mb-3">
            <label for="teammembersName" class="form-label"> Image<span class="error">*</span></label>
            <input type="file" class="form-control" name="blog_image" id="blog_image">
        </div>
    </div>    
    <div class="col-md-2">
        @if($blog_detail->image) 
            <a href="{{ asset('uploads/blog/'.$blog_detail->image) }}" target="_blank">
                <img src="{{ asset('uploads/blog/'.$blog_detail->image) }}" width="100">
            </a>    
        @endif
    </div>
    <div class="col-lg-6">
                            <div class="mb-3">
                                <label for="teammembersName" class="form-label">Key Words   <span class="error">Write Separated value Using Comma ( , )</span></label>
                                <input type="text" class="form-control" value="{{ $blog_detail->Key_words ?? '' }}" name="Key_words" id="Key_words">
                            </div>
                            <div class="error" id="Key_words_error"></div>
                        </div>

                        <div class="col-lg-4">
                            <div class="mb-3">
                                <label for="teammembersName" class="form-label">Author Name<span class="error">*</span></label>
                                <input type="text" class="form-control" value="{{ $blog_detail->author_name ?? '' }}" name="author_name" id="author_name">
                            </div>
                            <div class="error" id="author_name_error"></div>
                        </div>
                        <div class="col-lg-4">
                            <div class="mb-3">
                                <label for="teammembersName" class="form-label">Meta Title <span class="error">*</span></label>
                                <input type="text" class="form-control" value="{{ $blog_detail->page_title ?? '' }}" name="page_title" id="page_title">
                            </div>
                            <div class="error" id="page_title_error"></div>
                        </div>
                        <div class="col-lg-4">
                            <div class="mb-3">
                                <label for="teammembersName" class="form-label">Meta Description<span class="error">*</span></label>
                                <input type="text" class="form-control" value="{{ $blog_detail->meta_desc ?? '' }}" name="meta_desc" id="meta_desc">
                            </div>
                            <div class="error" id="meta_desc_error"></div>
                        </div>

    <div class="col-lg-12">
        <div class="mb-3">
            <label class="form-label" for="steparrow-gen-info-email-input">Description</label>
            <textarea name="blog_desc" class="blog_desc" class="form-control" id="editor4" placeholder="Enter Blog Description">{{ $blog_detail->description ?? '' }}</textarea>
        </div>
    </div>
</div>


<script src="https://cdn.ckeditor.com/4.16.2/standard/ckeditor.js"></script>
<script>
    CKEDITOR.replace('editor4',{extraPlugins: 'image,link',
            toolbar: [
                { name: 'document', items: ['Source', '-', 'Save', 'NewPage', 'Preview', 'Print', '-', 'Templates'] },
                { name: 'clipboard', items: ['Cut', 'Copy', 'Paste', 'PasteText', 'PasteFromWord', '-', 'Undo', 'Redo'] },
                { name: 'editing', items: ['Find', 'Replace', '-', 'SelectAll', '-', 'Scayt'] },
                { name: 'forms', items: ['Form', 'Checkbox', 'Radio', 'TextField', 'Textarea', 'Select', 'Button', 'ImageButton', 'HiddenField'] },
                '/',
                { name: 'basicstyles', items: ['Bold', 'Italic', 'Underline', 'Strike', '-', 'Subscript', 'Superscript', '-', 'RemoveFormat'] },
                { name: 'paragraph', items: ['NumberedList', 'BulletedList', '-', 'Outdent', 'Indent', '-', 'Blockquote', 'CreateDiv', '-', 'JustifyLeft', 'JustifyCenter', 'JustifyRight', 'JustifyBlock', '-', 'BidiLtr', 'BidiRtl', 'Language'] },
                { name: 'links', items: ['Link', 'Unlink', 'Anchor'] },
                { name: 'insert', items: ['Image', 'Flash', 'Table', 'HorizontalRule', 'Smiley', 'SpecialChar', 'PageBreak', 'Iframe'] },
                '/',
                { name: 'styles', items: ['Styles', 'Format', 'Font', 'FontSize'] },
                { name: 'colors', items: ['TextColor', 'BGColor'] },
                { name: 'tools', items: ['Maximize', 'ShowBlocks'] }
            ],
            removeButtons: '',
            height: 300
        });
</script>