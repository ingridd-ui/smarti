
<link href="<?php echo base_url(); ?>assets/plugins/img-resizer/resizer.css" rel="stylesheet">
<style>

    .avatar-view {
        display: block;
        margin: 15% auto 5%;
        height: 220px;
        width: 220px;
        border: 3px solid #fff;
        border-radius: 5px;
        box-shadow: 0 0 5px rgba(0,0,0,.15);
        cursor: pointer;
        overflow: hidden;
    }

    .avatar-view img {
        width: 100%;
    }

    .avatar-body {
        padding-right: 15px;
        padding-left: 15px;
    }

    .avatar-upload {
        overflow: hidden;
    }

    .avatar-upload label {
        display: block;
        float: left;
        clear: left;
        width: 100px;
    }

    .avatar-upload input {
        display: block;
    }

    .avater-alert {
        margin-top: 10px;
        margin-bottom: 10px;
    }

    .avatar-wrapper {
        height: 364px;
        width: 100%;
        margin-top: 15px;
        box-shadow: inset 0 0 5px rgba(0,0,0,.25);
        background-color: #fcfcfc;
        overflow: hidden;
    }

    .avatar-wrapper img {
        display: block;
        height: auto;
        max-width: 100%;
    }

    .avatar-preview {
        float: left;
        margin-top: 15px;
        margin-right: 15px;
        border: 1px solid #eee;
        border-radius: 4px;
        background-color: #fff;
        overflow: hidden;
    }

    .avatar-preview:hover {
        border-color: #ccf;
        box-shadow: 0 0 5px rgba(0,0,0,.15);
    }

    .avatar-preview img {
        width: 100%;
    }

    .preview-lg {
        height: 184px;
        width: 184px;
        margin-top: 15px;
    }

    .preview-md {
        height: 100px;
        width: 100px;
    }

    .preview-sm {
        height: 50px;
        width: 50px;
    }

    @media (min-width: 992px) {
        .avatar-preview {
            float: none;
        }
    }

    .loading {
        display: none;
        position: absolute;
        top: 0;
        right: 0;
        bottom: 0;
        left: 0;
        background: #fff url("../img/loading.gif") no-repeat center center;
        opacity: .75;
        filter: alpha(opacity=75);
        z-index: 20140628;
    }
</style>
<div style="padding: 0; border: 0; box-shadow: none; margin: 0;" class="panel widget">
    <div style="margin-bottom: 20px;" class="panel-heading vd_bg-grey">
        <h3 class="panel-title"> <span class="menu-icon"> 
                <i class="fa icon-pictures"></i> 
            </span><?php echo $this->lang->line('title_img_resizer'); ?></h3>
    </div>
    <div style="padding: 0; box-shadow: 0; " class="panel-body">
        <div class="" id="crop-avatar">
            <form id="_avatar_form" class="avatar-form" action="<?php echo base_url(); ?>general/imgresizer_upload" enctype="multipart/form-data" method="post">
                <data  data-caller ="" data-caller-img-previewer="-1" data-save-as = "<?php echo isset($save_as) ? $save_as : '-1'; ?>" 
                      data-src-folder="<?php echo isset($src_folder) ? $src_folder : '-1'; ?>" 
                      data-crop-width="<?php echo isset($img_width) ? $img_width : '200'; ?>" data-crop-height="<?php echo isset($img_height) ? $img_height : '200'; ?>" data-crop-resizable="true" 
                      data-aspectRatio ="<?php echo isset($img_aspectratio) ? $img_aspectratio : 'NaN'; ?>" 
                      id="_avatar-setting" style="display:none;">
                    
                </data>
                <div class="avatar-body">
                    <div class="avatar-upload">
                        <div class="form-inline">
                            <button id="avatarZoomin" class="btn btn-primary" data-method="zoom" data-option="0.1" type="button" title="Zoom In">
                                <span data-original-title="$().cropper(&quot;zoom&quot;, 0.1)" class="docs-tooltip" data-toggle="tooltip" title="">
                                    <span class="glyphicon glyphicon-zoom-in"></span>
                                </span>
                            </button>
                            <button id="avatarZoomout" class="btn btn-primary" data-method="zoom" data-option="-0.1" type="button" title="Zoom Out">
                                <span data-original-title="$().cropper(&quot;zoom&quot;, -0.1)" class="docs-tooltip" data-toggle="tooltip" title="">
                                    <span class="glyphicon glyphicon-zoom-out"></span>
                                </span>
                            </button>
                            <button id="avatarRotateleft" class="btn btn-primary" data-method="rotate" data-option="-90" type="button" title="Rotate Left">
                                <span data-original-title="$().cropper(&quot;rotate&quot;, -90)" class="docs-tooltip" data-toggle="tooltip" title="">
                                    <i class="fa fa-reply"></i>
                                </span>
                            </button>
                            <button id="avatarRotateright" class="btn btn-primary" data-method="rotate" data-option="90" type="button" title="Rotate Right">
                                <span data-original-title="$().cropper(&quot;rotate&quot;, 90)" class="docs-tooltip" data-toggle="tooltip" title="">
                                   <i class="fa fa-share"></i>
                                </span>
                            </button>
                            <label style="margin-right:5px;" class="btn btn-primary" for="avatarInput" title="Upload image file">
                                <span data-original-title="Import image with FileReader" class="docs-tooltip" data-toggle="tooltip" title="">
                                    <i class="fa fa-file-picture-o"></i>
                                </span>
                            </label>
                            <button id="_select_width" class="btn btn-default" type="button" title="Width"><?php echo isset($img_width) ? $img_width : '200'; ?></button> X
                             <button id="_select_height" class="btn btn-default" type="button" title="Height"><?php echo isset($img_height) ? $img_height : '200'; ?></button>

                        </div>
                        <input name="avatar_target_id" id="avatar_target_id" type="hidden">
                        <input class="avatar-src" name="avatar_src" type="hidden">
                        <input class="avatar-data" name="avatar_data" type="hidden">
                        <input class="avatar_folder" id="avatar_folder" name="avatar_folder" value="<?php echo isset($src_folder) ? $src_folder : '-1'; ?>" type="hidden">
                        <input class="avatar_filename" id="avatar_filename" name="avatar_filename" value="<?php echo isset($save_as) ? $save_as : '-1'; ?>" type="hidden">
                        
                        <input style="display: none"  class="avatar-input" id="avatarInput" name="avatar_file" type="file">
                    </div>
                    <div class="row">
                        <div class="col-md-9">
                            <div class="avatar-wrapper"></div>
                        </div>
                        <div class="col-md-3">
                            <div alt="Not Found" id="default_avatar" class="avatar-preview preview-lg"><img src="<?php echo base_url() ?>assets/plugins/img-resizer/example.jpg"></div>
                            <div alt="Not Found" class="avatar-preview preview-md"><img src="<?php echo base_url() ?>assets/plugins/img-resizer/example.jpg"></div>
                            <div alt="Not Found" class="avatar-preview preview-sm"><img src="<?php echo base_url() ?>assets/plugins/img-resizer/example.jpg"></div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="<?php echo base_url(); ?>assets/plugins/img-resizer/resizer_cropper.min.js"></script>
<script src="<?php echo base_url(); ?>assets/plugins/img-resizer/resizer.js"></script>
<script type="text/javascript">
    
</script>