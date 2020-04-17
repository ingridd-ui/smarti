<div id="temp_footer_pic_institution" class="hide">

</div>
<div id="temp_footer_form_institution" class="hide">

</div>
<div data-hascontent="no" id="institution_profile_pic" style="padding: 0; border: 0; box-shadow: none; margin: 0;" class="panel widget hide">

</div>
<div id="institution_form" data-delete-current-institutionile="false" data-have-logo="<?php echo (isset($record) && $record->logo != "") ? $record->logo : ""; ?>" style="padding: 0; border: 0; box-shadow: none; margin: 0;" class="panel widget">
    <div style="margin-bottom: 20px;" class="panel-heading vd_bg-grey">
        <h3 class="panel-title"> <span class="menu-icon"> 
                <i class="fa fa-gear"></i> 
            </span><?php echo $title; ?></h3>
        <div class="vd_panel-menu">
            <div  class="menu entypo-icon" > <i class="fa fa-refresh"></i> </div>
            <div  class="menu entypo-icon"> <i class="fa fa-gear"></i> </div>
            <div  onclick="closepopupform()" class="menu entypo-icon"> <i class="fa fa-times"></i> </div>
        </div>
    </div>

    <form id="frm_record" role="form" action="#" class="form-horizontal">
        <ul style="margin-bottom: 10px;" class="nav nav-tabs">
            <li class="active"><a data-toggle="tab" href="#institution_general_info"><?php echo $this->lang->line('general_info'); ?></a></li>
            <li class=""><a data-toggle="tab" href="#institution_adresse"><?php echo $this->lang->line('adresse'); ?></a></li>

            <li class="dropdown"> <a class="dropdown-toggle" data-toggle="dropdown" href="#"> <?php echo $this->lang->line('menu'); ?> <span class="caret"></span> </a>
                <ul class="dropdown-menu" role="menu">
                    <li><a onclick="closepopupform()" href="javascript:"><?php echo $this->lang->line('close'); ?></a></li>
                </ul>
            </li>
        </ul>


        <div style="margin-bottom: 0px;" class="tab-content mgbt-xs-20">
            <div id="institution_general_info" class="tab-pane active"> 
                <input type="hidden" name="target_institution" id="target_institution" value="<?php echo (isset($record)) ? $record->id : ""; ?>" />
                <div class="row">
                    <div class="col-xs-12 col-sm-6 col-md-8">
                        <div class="form-group">
                            <label class="col-sm-4 control-label"><?php echo $this->lang->line('nom'); ?></label>
                            <div class="col-sm-7 controls">
                                <input id="institution_nom" value="<?php echo (isset($record)) ? $record->nom : ""; ?>" class="validate[required, maxSize[64]]" name="institution_nom" type="text" placeholder="<?php echo $this->lang->line('nom'); ?>">
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="col-sm-4 control-label"><?php echo $this->lang->line('numregistration'); ?></label>
                            <div class="col-sm-7 controls">
                                <input id="institution_numregistration" value="<?php echo (isset($record)) ? $record->numReg : ""; ?>" name="institution_numregistration" type="text" class="validate[maxSize[16]]" placeholder="<?php echo $this->lang->line('numregistration'); ?>">
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="col-sm-4 control-label"><?php echo $this->lang->line('dateregistration'); ?></label>
                            <div class="col-sm-7 controls">
                                <div class="input-group input-border"> 
                                    <span class="input-group-addon no-bd no-bg"><i class="fa fa-calendar"></i></span>
                                    <input id="institution_dateregistration" value="<?php echo (isset($record)) ? gl_format_date($record->dateReg) : ""; ?>" name="institution_dateregistration" class="datepicker no-bd" type="text" placeholder="dd/mm/yyyy">
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="col-sm-4 control-label"><?php echo $this->lang->line('tel'); ?></label>
                            <div class="col-sm-7 controls">
                                <input id="institution_tel" name="institution_tel" value="<?php echo (isset($record)) ? $record->tel : ""; ?>" type="text" class="validate[maxSize[32]]" placeholder="<?php echo $this->lang->line('tel'); ?>">
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="col-sm-4 control-label"><?php echo $this->lang->line('email'); ?></label>
                            <div class="col-sm-7 controls">
                                <input id="institution_email" name="institution_email" value="<?php echo (isset($record)) ? $record->email : ""; ?>" type="text" placeholder="example@gmail.com" class="validate[maxSize[64], custom[email]]">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-sm-4 control-label"><?php echo $this->lang->line('devise'); ?></label>
                            <div class="col-sm-7 controls">
                                <input id="institution_devise" name="institution_devise" value="<?php echo (isset($record)) ? $record->devise : ""; ?>" type="text" placeholder="<?php echo $this->lang->line('devise'); ?>" class="validate[maxSize[8]]">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-sm-4 control-label"><?php echo $this->lang->line('taxpercentage'); ?></label>
                            <div class="col-sm-7 controls">
                                <input id="institution_taxpercentage" value="<?php echo (isset($record)) ? $record->tva : ""; ?>" name="institution_taxpercentage" type="text" placeholder="<?php echo $this->lang->line('taxpercentage'); ?>" class="">
                            </div>
                        </div>

                    </div>
                    <div  class="col-xs-6 col-md-4">
                        <div style="padding-left: 15px;" class="form-group">
                            <a href="javascript:" onclick="edit_logo()" >
                                <div id="institution_logopreviewcontenair" data-imgFolder = "" style="width: 240px; height: 140px; margin: 0; overflow: hidden;" class="thumbnail">

                                    <img  id="institution_logo"   alt="Image !!!" src="<?php echo base_url() . "assets/db_pictures/sys_logo/" . ((isset($record) && $record->logo != "") ? $record->logo : "default_logo.jpg"); ?>" />

                                </div>
                            </a>
                            <?php
                            if (isset($autorized_user)) {
                                ?>
                                <a onclick="institution_pictue(this)" data-current-mode="select" style="width:240px; margin-top: 5px;" class="btn btn-primary btn-sm"><i class="fa fa-folder"></i>  <?php echo $this->lang->line('select'); ?></a><br/>
                                <a style="width:240px; margin-top: 5px;" onclick="institution_deletePicture()" class="btn btn-warning btn-sm" href="javascript:"> <span class="glyphicon glyphicon-remove"></span>  <?php echo $this->lang->line('delete'); ?></a>
                                <?php
                            }
                            ?>

                        </div>
                    </div>
                </div>
            </div>

            <div id="institution_adresse" class="tab-pane">
                <div class="row">
                    <div class="col-xs-12 col-sm-6 col-md-8">
                        <div class="form-group">
                            <label class="col-sm-4 control-label"><?php echo $this->lang->line('adresse'); ?></label>
                            <div class="col-sm-7 controls">
                                <input id="institution_line1" class="validate[required, maxSize[64]]" name="institution_line1" value="<?php echo (isset($record)) ? $record->adrLigne1 : ""; ?>" type="text" placeholder="<?php echo $this->lang->line('adresse'); ?>">
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="col-sm-4 control-label"></label>
                            <div class="col-sm-7 controls">
                                <input id="institution_line2" name="institution_line2" value="<?php echo (isset($record)) ? $record->adrLigne2 : ""; ?>" type="text" class="validate[maxSize[64]]" placeholder="<?php echo $this->lang->line('adresse'); ?>">
                            </div>
                        </div>


                        <div class="form-group">
                            <label class="col-sm-4 control-label"></label>
                            <div class="col-sm-7 controls">
                                <input id="institution_line3" name="institution_line3" type="text" value="<?php echo (isset($record)) ? $record->adrLigne3 : ""; ?>" class="validate[maxSize[64]]" placeholder="<?php echo $this->lang->line('adresse'); ?>">
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="col-sm-4 control-label"><?php echo $this->lang->line('ville'); ?></label>
                            <div class="col-sm-7 controls">
                                <input id="institution_ville" name="institution_ville" type="text" value="<?php echo (isset($record)) ? $record->ville : ""; ?>" placeholder="<?php echo $this->lang->line('ville'); ?>" class="validate[maxSize[32]]">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-sm-4 control-label"><?php echo $this->lang->line('boitepostal'); ?></label>
                            <div class="col-sm-7 controls">
                                <input id="institution_boitepostal" name="institution_boitepostal" type="text" value="<?php echo (isset($record)) ? $record->bp : ""; ?>" placeholder="<?php echo $this->lang->line('boitepostal'); ?>" class="validate[maxSize[8]]">
                            </div>
                        </div>

                    </div>
                    <div  class="col-xs-6 col-md-4">

                    </div>
                </div>
            </div>
        </div>
</div>

</form>
</div>
<style>
    #institution_form .tab-pane{
        min-height: 320px !important;
    }

    #institution_logo {
        height: 100%;
        margin: auto;
        max-height: 130px;
        max-width: 240px;
        width: 100%;
    }
</style>
<script type="text/javascript">
                                var ajax_img_data = null;
                                jQuery(document).ready(function ($) {
                                    if (!skipreadyfunction) {
                                        $(".datepicker").datepicker({
                                            language: '<?php echo $this->session->userdata('language'); ?>',
                                            format: 'dd/mm/yyyy',
                                            autoclose: true
                                        });

                                        var oTable = $("#adjust_rec_datatable").dataTable({
                                            "language": {"url": "<?php echo base_url(); ?>assets/plugins/dataTables/language.<?php
                                echo $this->session->userdata('language');
                                ;
                                ?>.js"},
                                            "iDisplayLength": 10,
                                            "aLengthMenu": [10, 25, 50, 100],
                                            "sPaginationType": "full_numbers", "aoColumns":
                                                    [
                                                        null,
                                                        null,
                                                        null,
                                                        null,
                                                        {"bSortable": false}
                                                    ]
                                        });
                                    }

                                });
                                
                                skipreadyfunction = true;
                                
                                function institution_prepare_img_upload() {
                                    if ($("#institution_form").attr("data-have-logo") != "") {
                                        $("#institution_form").attr("data-current-logo", "true");
                                    }
                                    var avatarForm = $("#_avatar_form"),
                                            current_previewer = $("#default_avatar img").clone(),
                                            caller_previewer = $("#_avatar-setting").attr("data-caller-img-previewer");
                                    ajax_img_data = new FormData(avatarForm[0]);
                                    $("#institution_form").fadeIn().removeClass("hide");
                                    $("#institution_profile_pic").fadeOut().addClass("hide");
                                    popup_header_footer(false, $("#temp_footer_form_institution").html());
                                    $("#_avatar_img_validate").attr("onclick", "institution_prepare_img_upload()");
                                    $("#_avatar_img_cancel").attr("onclick", "institution_cancel_pic()");
                                    $("#institution_logopreviewcontenair").empty();
                                    $("#institution_logopreviewcontenair").append(current_previewer);
                                }

                                function institution_cancel_pic() {
                                    $("#institution_form").fadeIn().removeClass("hide");
                                    $("#institution_profile_pic").fadeOut().addClass("hide");
                                    popup_header_footer(false, $("#temp_footer_form_institution").html());
                                    $("#_avatar_img_validate").attr("onclick", "institution_prepare_img_upload()");
                                    $("#_avatar_img_cancel").attr("onclick", "institution_cancel_pic()");
                                }


                                function institution_pictue(me) {
                                    if ($("#institution_profile_pic").attr("data-hascontent") == "yes") {
                                        $("#institution_profile_pic").fadeIn().removeClass("hide");
                                        $("#institution_form").fadeOut().addClass("hide");
                                        popup_header_footer(false, $("#temp_footer_pic_institution").html());
                                    } else {
                                        try {
                                            $("#_popup_contenair").addClass("modal-lg");
                                            // var setpopup = false;
                                            //var popupCurrentContent="";
                                            $.ajax({
                                                type: "POST",
                                                url: "<?php echo base_url(); ?>general/imgresizer/true",
                                                data: {
                                                    src_folder: "sys_logo",
                                                    avatar_filename: "",
                                                },
                                                success: function (data) {
                                                    result = isjson(data);
                                                    if (result) {

                                                        var content = $("#_popup_modal").html();
                                                        $("#institution_profile_pic").empty();
                                                        $("#institution_profile_pic").html(result.view);
                                                        $("#institution_profile_pic").attr("data-hascontent", "yes");

                                                        $("#institution_profile_pic").fadeIn().removeClass("hide");
                                                        $("#institution_form").fadeOut().addClass("hide");
                                                        $("#temp_footer_form_institution").html($("#_popup_footer").html());
                                                        $("#_avatar-setting").attr("data-aspectRatio", "NaN");

                                                        footer = (typeof result.footer == 'undefined') ? null : result.footer;

                                                        popup_header_footer(false, footer);

                                                        $("#_avatar_img_cancel").attr("onclick", "institution_cancel_pic()");
                                                        $("#_avatar_img_validate").attr("onclick", "institution_prepare_img_upload()");
                                                        $("#temp_footer_pic_institution").html(footer);
                                                        $("#_popup_modal").modal("show");


                                                    } else {
                                                        notify("<?php echo $this->lang->line('jsserverencountererror'); ?>", null, "warning");
                                                    }
                                                }
                                            });
                                        } catch (err) {
                                            notify(err, null, "warning");
                                        }
                                    }
                                }

                                function institution_deletePicture() {
                                    ajax_img_data = null;
                                    $("#institution_logopreviewcontenair img").attr("src", "");
                                    if ($("#institution_form").attr("data-have-logo") != "") {
                                        $("#institution_form").attr("data-current-logo", "true");
                                    }

                                }

                                function upload_inst_logo(code) {
                                    if ($("#institution_form").attr("data-current-logo") == "true") {
                                        $.ajax({
                                            url: "<?php echo base_url(); ?>administration/delete_institution_logo",
                                            type: "post",
                                            async: false,
                                            data: {
                                                target: code,
                                                picture: $("#institution_form").attr("data-have-logo")
                                            },
                                            success: function (data) {
                                                result = isjson(data);
                                                if (result) {
                                                    $("#institution_form").attr("data-have-logo", "");
                                                } else {
                                                    return false;
                                                }
                                            }
                                        });
                                    }


                                    if (ajax_img_data != null) {
                                        try {
                                            if (!!window.FormData) {

                                                $.ajax({
                                                    url: "<?php echo base_url(); ?>general/imgresizer_upload",
                                                    type: "post",
                                                    async: false,
                                                    data: ajax_img_data,
                                                    processData: false,
                                                    contentType: false,
                                                    success: function (data) {
                                                        result = isjson(data);
                                                        if (result) {
                                                            $("#_this_intitution_logo").attr("src", $("#institution_logopreviewcontenair img").attr("src"));
                                                            $("#institution_form").attr("data-have-logo", result.img_name);
                                                        }
                                                    }
                                                });
                                            } else {
                                                notify(lang.msg_browser_not_support, null, "warning");
                                            }
                                        } catch (err) {
                                            notify("<?php echo $this->lang->line('jsserverencountererror'); ?>", null, "warning");
                                        }
                                    }
                                }



                                function inst_conf_UpdateRecord() {
                                    if ($("#frm_record").validationEngine("validate")) {
                                        confirmbox("updateRecord()");
                                    }
                                }
                                function updateRecord() {
                                    upload_inst_logo($("#target_institution").val());

                                    $.ajax({
                                        type: "POST",
                                        data: {
                                            target: $("#target_institution").val(),
                                            nom: $("#institution_nom").val(),
                                            numReg: $("#institution_numregistration").val(),
                                            dateReg: $("#institution_dateregistration").val(),
                                            email: $("#institution_email").val(),
                                            tel: $("#institution_tel").val(),
                                            devise: $("#institution_devise").val(),
                                            tva: $("#institution_taxpercentage").val(),
                                            ville: $("#institution_ville ").val(),
                                            bp: $("#institution_boitepostal").val(),
                                            adrLigne1: $("#institution_line1").val(),
                                            adrLigne2: $("#institution_line2").val(),
                                            adrLigne3: $("#institution_line3").val(),
                                            logo: $("#institution_form").attr("data-have-logo")
                                        },
                                        url: "<?php echo base_url() . "administration/update_institution"; ?>",
                                        success: function (data) {
                                            result = isjson(data);
                                            if (result) {
                                                switch (result.status) {
                                                    case "success":
                                                        notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");
                                                        closepopupform();
                                                        break;
                                                    default :
                                                        closepopupform();
                                                        notify("<?php echo $this->lang->line('jsupdfail'); ?>", null, "error");
                                                        break;
                                                }
                                            } else {
                                                notify("<?php echo $this->lang->line('jsupdfail'); ?>", null, "error");
                                            }
                                        }
                                    });
                                }

                                function edit_logo() {
                                    institution_pictue();
                                    //imgresizerform("institution_logopreviewcontenair", "logo", "<?php echo (isset($imgFolder)) ? $imgFolder : ''; ?>", true);
                                }



</script>