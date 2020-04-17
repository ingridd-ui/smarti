<div id="staff_demission_form" style="padding: 0; border: 0; box-shadow: none; margin: 0;" class="panel widget hide">
    <div style="margin-bottom: 20px;" class="panel-heading vd_bg-grey">
        <h3 class="panel-title"> <span class="menu-icon"> 
                <i class="fa fa-legal"></i> 
            </span><span id="title_description_displayer"></span> <?php echo $this->lang->line('demission'); ?></h3>
        <div class="vd_panel-menu">
            <div  onclick="close_staff_demission_form()" class="menu entypo-icon"> <i class="fa fa-times"></i> </div>
        </div>
    </div>
    <div style="padding: 0; box-shadow: 0; " class="panel-body">
        <div style="margin-bottom: 10px;" class="row">
            <div class="col-xs-12 col-sm-6 col-md-8">
                <div class="form-group">

                    <div title="<?php echo $this->lang->line('datedemission'); ?>" style="padding-left: 10px;" class="col-sm-7 controls">
                        <div class="input-group input-border"> 
                            <span class="input-group-addon no-bd no-bg"><i class="fa fa-calendar"></i></span>
                            <input title="<?php echo $this->lang->line('datedemission'); ?>" id="staff_demission_date"  name="staff_demission_date" class="datepicker no-bd validate[required]]" type="text" placeholder="<?php echo $this->lang->line('datedemission'); ?> (dd/mm/yyyy)">
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div style="overflow-y: auto;" id="description_content_displayer" class="thumbnail width-100">
            <textarea placeholder="<?php echo $this->lang->line('motif'); ?>" style="height:250px;" name="staff_demission_motif_text" id="staff_demission_motif_text"></textarea>
        </div>
    </div>
</div>

<div id="temp_footer_pic_staff" class="hide">

</div>
<div id="temp_footer_form_staff" class="hide">

</div>
<div data-hascontent="no" id="staff_profile_pic" style="padding: 0; border: 0; box-shadow: none; margin: 0;" class="panel widget hide">

</div>
<div id="staff_form" data-delete-current-staffile="false" data-have-profile-picture="<?php echo (isset($record) && $record->picture != "") ? $record->picture : ""; ?>" style="padding: 0; border: 0; box-shadow: none; margin: 0;" class="panel widget">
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
            <li class="active"><a data-toggle="tab" href="#staff_general_info"><?php echo $this->lang->line('general_info'); ?></a></li>
            <li class=""><a data-toggle="tab" href="#staff_others_details"><?php echo $this->lang->line('others_details'); ?></a></li>
            <li class="dropdown"> <a class="dropdown-toggle" data-toggle="dropdown" href="#"> <?php echo $this->lang->line('menu'); ?> <span class="caret"></span> </a>
                <ul class="dropdown-menu" role="menu">
                    <li><a onclick="closepopupform()" href="javascript:"><?php echo $this->lang->line('close'); ?></a></li>
                </ul>
            </li>
        </ul>
        <div style="margin-bottom: 0px;" class="tab-content mgbt-xs-20">
            <div id="staff_general_info" class="tab-pane active"> 
                <input type="hidden" name="recordID" id="recordID" value="<?php if (isset($record)) echo $record->id; ?>" />
                <div class="row">
                    <div class="col-xs-12 col-sm-6 col-md-8">
                        <div class="form-group">
                            <label class="col-sm-4 control-label"><?php echo $this->lang->line('matricule'); ?></label>
                            <div class="col-sm-7 controls">
                                <input id="staff_matricule" value="<?php if (isset($record)) echo $record->matricule ; ?>" class="validate[maxSize[32]]" name="staff_matricule" type="text">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-sm-4 control-label"><?php echo $this->lang->line('firstname'); ?></label>
                            <div class="col-sm-7 controls">
                                <input id="staff_firstname" value="<?php if (isset($record)) echo $record->nom; ?>" class="validate[required, maxSize[32]]" name="staff_firstname" type="text">
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="col-sm-4 control-label"><?php echo $this->lang->line('lastname'); ?></label>
                            <div class="col-sm-7 controls">
                                <input id="staff_lastname" value="<?php if (isset($record)) echo $record->prenom; ?>" name="staff_lastname" type="text" class="validate[maxSize[64]]">
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="col-sm-4 control-label"><?php echo $this->lang->line('datenaiss'); ?></label>
                            <div class="col-sm-7 controls">
                                <div class="input-group input-border"> 
                                    <span class="input-group-addon no-bd no-bg"><i class="fa fa-calendar"></i></span>
                                    <input id="staff_datenaiss" value="<?php if (isset($record)) echo date("d/m/Y", strtotime($record->dateNaiss)); ?>" name="staff_datenaiss" class="datepicker no-bd validate[required]]" type="text" placeholder="dd/mm/yyyy">
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="col-sm-4 control-label"><?php echo $this->lang->line('joinday'); ?></label>
                            <div class="col-sm-7 controls">
                                <div class="input-group input-border"> 
                                    <span class="input-group-addon no-bd no-bg"><i class="fa fa-calendar"></i></span>
                                    <input id="staff_joinday" value="<?php if (isset($record)) echo date("d/m/Y", strtotime($record->dateEngagement)); ?>" name="staff_joinday" class="datepicker no-bd validate[required]]" type="text" placeholder="dd/mm/yyyy">
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="col-sm-4 control-label"><?php echo $this->lang->line('categorie'); ?></label>
                            <div class="col-sm-7 controls">
                                <select id="staff_categorie" placeholder="<?php echo $this->lang->line("categorie"); ?>" class=" width-100">
                                    <option></option>
                                    <?php $rsCategorie->getSelectOption("description", (isset($record)) ? $record->idCategorie : NULL); ?>
                                </select>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-sm-4 control-label"><?php echo $this->lang->line('profession'); ?></label>
                            <div class="col-sm-7 controls">
                                <input id="staff_profession" value="<?php if (isset($record)) echo $record->profession; ?>" class="validate[required, maxSize[32]]" name="staff_profession" type="text">
                            </div>
                        </div>
                    </div>
                    <div  class="col-xs-6 col-md-4">
                        <div style="padding-left: 15px;" class="form-group">
                            <a href="javascript:" onclick="editPicture()" >
                                <div id="staff_imgpreviewcontenair" data-imgFolder = "" style="width: 184px; height: 184px; margin: 0; overflow: hidden;" class="thumbnail">
                                    <img  id="staff_img" width="180px" height="180px"  alt="Image !!!" src="<?php if (isset($record) && $record->picture != "") echo base_url() . "dbfiles/personnel_photo/" . $record->picture; ?>" />
                                </div>
                            </a>
                            <a onclick="staff_pictue(this)" data-current-mode="select" style="width:185px; margin-top: 5px;" class="btn btn-primary btn-sm"><i class="fa fa-folder"></i>  <?php echo $this->lang->line('selectpic'); ?></a><br/>
                            <a style="width:185px; margin-top: 5px;" onclick="staff_deletePicture()" style="width: 184px;" class="btn btn-warning btn-sm" href="javascript:"> <span class="glyphicon glyphicon-remove"></span>  <?php echo $this->lang->line('deletepic'); ?></a>
                        </div>
                        <div style="padding-left: 15px;" class="vd_radio radio-success">
                            <div class="form-group">
                                <input  <?php if (isset($record) && $record->sexe == "m") echo "checked"; ?> type="radio"  value="m" id="staff_sexe_m" name="staff_sexe">
                                <label for="staff_sexe_m"> <?php echo $this->lang->line('m'); ?></label>
                                <input <?php if (isset($record) && $record->sexe == "f") echo "checked"; ?> type="radio"  value="f" id="staff_sexe_f" name="staff_sexe">
                                <label for="staff_sexe_f"> <?php echo $this->lang->line('f'); ?> </label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div id="staff_others_details" class="tab-pane">

                <div style="margin:0;" class="row">
                    <div class="col-md-6">
                        <div style="margin-bottom:0; min-height: 200px;" class="panel widget light-widget panel-bd-left">
                            <div style="padding:5px 15px;" class="panel-body">
                                <div class="form-group">
                                    <div class="col-md-12">
                                        <div class="label-wrapper">
                                            <label class="control-label"><?php echo $this->lang->line('adressedom'); ?></label>
                                        </div>
                                        <textarea id="addresseDomicile" name="addresseDomicile" class="validate[maxSize[128]]" placeholder="<?php echo $this->lang->line('adressedom'); ?>"><?php if (isset($record)) echo $record->addresseDomicile; ?></textarea>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <div class="col-md-12">
                                        <div class="label-wrapper">
                                            <label class="control-label"><?php echo $this->lang->line('bank'); ?></label>
                                        </div>
                                        <select id="bank" placeholder="<?php echo $this->lang->line("bank"); ?>" class=" width-100">
                                            <option></option>
                                            <?php $rsBank->getSelectOption("description", (isset($record)) ? $record->idBank : NULL); ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <div class="col-md-12">
                                        <div class="label-wrapper">
                                            <label class="control-label"><?php echo $this->lang->line('numerocompte'); ?></label>
                                        </div>
                                        <input id="numerocompte" value="<?php if (isset($record)) echo $record->numerocompte; ?>" name="numerocompte" type="text" class="validate[maxSize[48]]">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <div class="col-md-12">
                                        <div class="label-wrapper">
                                            <label class="control-label"><?php echo $this->lang->line('numcnsss'); ?></label>
                                        </div>
                                        <input id="numcnsss" value="<?php if (isset($record)) echo $record->numerocnss; ?>" name="numcnsss" type="text" class="validate[maxSize[48]]">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <div class="col-md-12">
                                <div class="label-wrapper">
                                    <label class="control-label"><?php echo $this->lang->line('tel'); ?></label>
                                </div>
                                <input id="staff_tel" value="<?php if (isset($record)) echo $record->tel; ?>" name="staff_tel" type="text" class="validate[maxSize[32]]">
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="col-md-12">
                                <div class="label-wrapper">
                                    <label class="control-label"><?php echo $this->lang->line('email'); ?></label>
                                </div>
                                <input id="staff_email" value="<?php if (isset($record)) echo $record->email; ?>" name="staff_email" type="text" placeholder="example@gmail.com" class="validate[maxSize[64], custom[email]]">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
<style>
    #staff_form .tab-pane{
        min-height: 320px !important;
    }
</style>
<script type="text/javascript">
    var ajax_img_data = null;
    jQuery(document).ready(function ($) {
        $(".datepicker").datepicker({
            language: '<?php echo $this->session->userdata('language'); ?>',
            format: 'dd/mm/yyyy',
            autoclose: true
        });
        $("#bank, #staff_categorie").select2({alowClear: true})
        // $('#staff_demission_motif_text').wysihtml5();

    });
    function staff_prepare_img_upload() {
        if ($("#staff_form").attr("data-have-profile-picture") != "") {
            $("#staff_form").attr("data-delete-current-profile", "true");
        }
        var avatarForm = $("#_avatar_form"),
                current_previewer = $("#default_avatar img").clone(),
                caller_previewer = $("#_avatar-setting").attr("data-caller-img-previewer");
        ajax_img_data = new FormData(avatarForm[0]);
        $("#staff_form").fadeIn().removeClass("hide");
        $("#staff_profile_pic").fadeOut().addClass("hide");
        popup_header_footer(false, $("#temp_footer_form_staff").html());
        $("#_avatar_img_validate").attr("onclick", "staff_prepare_img_upload()");
        $("#_avatar_img_cancel").attr("onclick", "staff_cancel_pic()");
        $("#staff_imgpreviewcontenair").empty();
        $("#staff_imgpreviewcontenair").append(current_previewer);
    }

    function staff_cancel_pic() {
        $("#staff_form").fadeIn().removeClass("hide");
        $("#staff_profile_pic").fadeOut().addClass("hide");
        popup_header_footer(false, $("#temp_footer_form_staff").html());
        $("#_avatar_img_validate").attr("onclick", "staff_prepare_img_upload()");
        $("#_avatar_img_cancel").attr("onclick", "staff_cancel_pic()");
    }

    function staff_pictue(me) {
        if ($("#staff_profile_pic").attr("data-hascontent") == "yes") {
            $("#staff_profile_pic").fadeIn().removeClass("hide");
            $("#staff_form").fadeOut().addClass("hide");
            popup_header_footer(false, $("#temp_footer_pic_staff").html());
        } else {
            try {
                $("#_popup_contenair").addClass("modal-lg");
                // var setpopup = false;
                //var popupCurrentContent="";
                wait();
                $.ajax({
                    type: "POST",
                    url: "<?php echo base_url(); ?>resourcehumaine/personnel_imgresizer/true",
                    success: function (data) {
                        unwait();
                        result = isjson(data);
                        if (result) {

                             var content = $("#_popup_modal").html();
                            $("#staff_profile_pic").empty();
                            $("#staff_profile_pic").html(result.view);
                            $("#staff_profile_pic").attr("data-hascontent", "yes");

                            $("#staff_profile_pic").fadeIn().removeClass("hide");
                            $("#staff_form").fadeOut().addClass("hide");
                            $("#temp_footer_form_staff").html($("#_popup_footer").html());

                            footer = (typeof result.footer == 'undefined') ? null : result.footer;

                            popup_header_footer(false, footer);

                            $("#_avatar_img_cancel").attr("onclick", "staff_cancel_pic()");
                            $("#_avatar_img_validate").attr("onclick", "staff_prepare_img_upload()");
                            $("#temp_footer_pic_staff").html(footer);
                            $("#_popup_modal").modal("show");


                        } else {
                            notify("<?php echo $this->lang->line('jsupdfail'); ?>", null, "warning");
                        }
                    }
                });
            } catch (err) {
                notify(err, null, "warning");
            }
        }
    }

    function staff_deletePicture() {
        ajax_img_data = null;
        $("#staff_imgpreviewcontenair img").attr("src", "");
        if ($("#staff_form").attr("data-have-profile-picture") != "") {
            $("#staff_form").attr("data-delete-current-profile", "true");
        }

    }

    function upload_picture(code) {
        if ($("#staff_form").attr("data-delete-current-profile") == "true") {
            wait();
            $.ajax({
                url: "<?php echo base_url(); ?>resourcehumaine/delete_staff_profile_picture",
                type: "post",
                async: false,
                data: {
                    target: code,
                    picture: $("#staff_form").attr("data-have-profile-picture")
                },
                success: function (data) {
                    unwait();
                    result = isjson(data);
                    if (result) {
                        $("#staff_form").attr("data-have-profile-picture", "");
                    } else {
                        return false;
                    }
                }
            });
        }


        if (ajax_img_data != null) {
            try {
                if (!!window.FormData) {
                    wait();
                    $.ajax({
                        url: "<?php echo base_url(); ?>resourcehumaine/personnel_upload_photo",
                        type: "post",
                        async: false,
                        data: ajax_img_data,
                        processData: false,
                        contentType: false,
                        success: function (data) {
                            unwait();
                            result = isjson(data);
                            if (result) {
                                $("#staff_form").attr("data-have-profile-picture", result.img_name);
                            }
                        }
                    });
                } else {
                    notify(lang.msg_browser_not_support, null, "warning");
                }
            } catch (err) {
                notify("<?php echo $this->lang->line('jsupdfail'); ?>", null, "warning");
            }
        }
    }

    function update_staff_picture(target, pic) {
        wait();
        $.ajax({
            url: "<?php echo base_url(); ?>resourcehumaine/update_staff_picture",
            type: "POST",
            async: false,
            data: {
                target: target,
                pic: pic
            },
            success: function (data) {
                unwait();
                result = isjson(data);
                if (result) {
                    $("#staff_form").attr("data-have-profile-picture", result.img_name);
                }
            }
        });
    }





    function confUpdateRecord() {
        if ($("#frm_record").validationEngine("validate")) {
            confirmbox("updateRecord()");
        }
    }
    function updateRecord() {
        wait();
        upload_picture($("#recordID").val());
        $.ajax({
            type: "POST",
            data: {
                target_code: $("#recordID").val(),
                matricule: $("#staff_matricule").val(),
                nom: $("#staff_firstname").val(),
                prenom: $("#staff_lastname").val(),
                sexe: $("input[name=staff_sexe]:checked").val(),
                dateEngagement: $("#staff_joinday").val(),
                dateNaiss: $("#staff_datenaiss").val(),
                email: $("#staff_email").val(),
                tel: $("#staff_tel").val(),
                idCategorie: $("#staff_categorie").val(),
                picture: $("#staff_form").attr("data-have-profile-picture"),
                addresseDomicile: $("#addresseDomicile").val(),
                idBank: $("#bank").val(),
                numerocompte: $("#numerocompte").val(),
                numerocnss: $("#numcnsss").val(),
                profession: $("#staff_profession").val()
            },
            url: "<?php echo base_url() . "resourcehumaine/update_staff"; ?>",
            success: function (data) {
                unwait();
                result = isjson(data);
                if (result) {
                    switch ($.trim(result.status)) {
                        case "success":
                            notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");
                            ajaxview('<?php echo base_url(); ?>resourcehumaine/maj_personnelle');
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

    function confSavenewrecord_staff() {
        if ($("#frm_record").validationEngine("validate")) {
            confirmbox("savenewrecord()");
        }
    }

    function savenewrecord() {
        var sexe = (typeof ($("input[name=staff_sexe]:checked").val()) == 'undefined') ? "m" : $("input[name=staff_sexe]:checked").val();
        wait();
        $.ajax({
            type: "POST",
            data: {
                matricule: $("#staff_matricule").val(),
                idCategorie: $("#staff_categorie").val(),
                nom: $("#staff_firstname").val(),
                prenom: $("#staff_lastname").val(),
                sexe: sexe,
                dateEngagement: $("#staff_joinday").val(),
                dateNaiss: $("#staff_datenaiss").val(),
                email: $("#staff_email").val(),
                tel: $("#staff_tel").val(),
                picture: $("#staff_form").attr("data-have-profile-picture"),
                addresseDomicile: $("#addresseDomicile").val(),
                idBank: $("#bank").val(),
                numerocompte: $("#numerocompte").val(),
                numerocnss: $("#numcnsss").val(),
                profession: $("#staff_profession").val()
            },
            url: "<?php echo base_url() . "resourcehumaine/savenew_staff"; ?>",
            success: function (data) {
                unwait();
                result = isjson(data);
                if (result) {
                    switch ($.trim(result.status)) {
                        case "success":
                            var t = result.target;
                            notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");
                            upload_picture(result.target);

                            if ($("#staff_form").attr("data-have-profile-picture") != "") {
                                update_staff_picture(t, $("#staff_form").attr("data-have-profile-picture"));
                            }

                            ajaxview('<?php echo base_url(); ?>resourcehumaine/maj_personnelle');
                            closepopupform();
                            break;
                        default :
                            notify("<?php echo $this->lang->line('jsupdfail'); ?>", null, "error");
                            break;
                    }
                } else {
                    notify("<?php echo $this->lang->line('jsupdfail'); ?>", null, "warning");
                }
            }
        });
    }

    function show_demission_form(me) {
        $("#staff_form").fadeOut().addClass("hide");
        $("#staff_demission_form").fadeIn().removeClass("hide");
        $("#temp_footer_form_staff").html($("#_popup_footer").html());
        var footer = '<button class="btn btn-primary" onclick="conf_demission()"><?php echo $this->lang->line('save'); ?></button>';
        popup_header_footer(false, footer);
    }

    function close_staff_demission_form() {
        $("#staff_demission_form").fadeOut().addClass("hide");
        $("#staff_form").fadeIn().removeClass("hide");
        popup_header_footer(false, $("#temp_footer_form_staff").html());
    }

    function conf_demission() {
        if ($("#staff_demission_date").validationEngine("validate")) {
            confirmbox("ajax_demission()");
        }
    }

    function ajax_demission() {
        wait();
        $.ajax({
            type: "POST",
            data: {
                target_code: $("#recordID").val(),
                motif: $("#staff_demission_motif_text").val(),
                date: $("#staff_demission_date").val(),
            },
            url: "<?php echo base_url() . "resourcehumaine/update_staff_demission"; ?>",
            success: function (data) {
                unwait();
                result = isjson(data);
                if (result) {
                    switch ($.trim(result.status)) {
                        case "success":
                            notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");
                            ajaxview('<?php echo base_url(); ?>resourcehumaine/maj_personnelle');
                            closepopupform();
                            break;
                        default :
                            notify("<?php echo $this->lang->line('jsupdfail'); ?>", null, "error");
                            break;
                    }
                } else {
                    notify("<?php echo $this->lang->line('jsupdfail'); ?>", null, "error");
                }
            }
        });
    }
</script>