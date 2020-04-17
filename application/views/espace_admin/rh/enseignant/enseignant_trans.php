<div id="enseignant_demission_form" style="padding: 0; border: 0; box-shadow: none; margin: 0;" class="panel widget hide">
    <div style="margin-bottom: 20px;" class="panel-heading vd_bg-grey">
        <h3 class="panel-title"> <span class="menu-icon">
                <i class="fa fa-legal"></i>
            </span><span id="title_description_displayer"></span> <?php echo $this->lang->line('demission'); ?></h3>
        <div class="vd_panel-menu">
            <div  onclick="close_enseignant_demission_form()" class="menu entypo-icon"> <i class="fa fa-times"></i> </div>
        </div>
    </div>
    <div style="padding: 0; box-shadow: 0; " class="panel-body">
        <div style="margin-bottom: 10px;" class="row">
            <div class="col-xs-12 col-sm-6 col-md-8">
                <div class="form-group">

                    <div title="<?php echo $this->lang->line('datedemission'); ?>" style="padding-left: 10px;" class="col-sm-7 controls">
                        <div class="input-group input-border">
                            <span class="input-group-addon no-bd no-bg"><i class="fa fa-calendar"></i></span>
                            <input title="<?php echo $this->lang->line('datedemission'); ?>" id="enseignant_demission_date"  name="enseignant_demission_date" class="datepicker no-bd validate[required]]" type="text" placeholder="<?php echo $this->lang->line('datedemission'); ?> (dd/mm/yyyy)">
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div style="overflow-y: auto;" id="description_content_displayer" class="thumbnail width-100">
            <textarea style="height:250px;" name="enseignant_demission_motif_text" id="enseignant_demission_motif_text"></textarea>
        </div>
    </div>
</div>
<div id="temp_footer_pic" class="hide">
</div>
<div id="temp_footer_form" class="hide">
</div>
<div data-hascontent="no" id="enseignant_profile_pic" style="padding: 0; border: 0; box-shadow: none; margin: 0;" class="panel widget hide">
</div>
<div id="enseignant_form" data-delete-current-enseignant_profile="false" data-have-enseignant_profile-picture="<?php echo (isset($record) && $record->picture != "") ? $record->picture : ""; ?>" style="padding: 0; border: 0; box-shadow: none; margin: 0;" class="panel widget">
    <div style="margin-bottom: 20px;" class="panel-heading vd_bg-grey">
        <h3 class="panel-title"> <span class="menu-icon">
                <i class="fa fa-gear"></i>
            </span><?php echo $this->lang->line('gestionenseignant'); ?></h3>
        <div class="vd_panel-menu">
            <div  class="menu entypo-icon" > <i class="fa fa-refresh"></i> </div>
            <div  class="menu entypo-icon"> <i class="fa fa-gear"></i> </div>
            <div  onclick="closepopupform()" class="menu entypo-icon"> <i class="fa fa-times"></i> </div>
        </div>
    </div>
    <form id="frm_enseignant" role="form" action="#" class="form-horizontal">
        <input type="hidden" name="recordID" id="recordID" value="<?php if (isset($record)) echo $record->id; ?>" />
        <ul style="margin-bottom: 10px;" class="nav nav-tabs">
            <li class="active"><a data-toggle="tab" href="#enseignant_general_info"><?php echo $this->lang->line('general_info'); ?></a></li>
            <li class=""><a data-toggle="tab" href="#enseignant_general_matiere"><?php echo $this->lang->line('others_details'); ?></a></li>
        </ul>
        <div style="margin-bottom: 0px;" class="tab-content mgbt-xs-20">
            <div id="enseignant_general_info" class="tab-pane active">
                <div class="row">
                    <div class="col-xs-12 col-sm-6 col-md-8">
                        <div class="form-group">
                            <label class="col-sm-4 control-label"><?php echo $this->lang->line('matricule'); ?></label>
                            <div class="col-sm-7 controls">
                                <input id="enseignant_matricule" value="<?php if (isset($record)) echo $record->matricule; ?>" name="enseignant_matricule" type="text" class="validate[maxSize[32]]">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-sm-4 control-label"><?php echo $this->lang->line('firstname'); ?></label>
                            <div class="col-sm-7 controls">
                                <input id="enseignant_firstname" value="<?php if (isset($record)) echo $record->nom; ?>" class="validate[required, maxSize[32]]" name="enseignant_firstname" type="text">
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="col-sm-4 control-label"><?php echo $this->lang->line('lastname'); ?></label>
                            <div class="col-sm-7 controls">
                                <input id="enseignant_lastname" value="<?php if (isset($record)) echo $record->prenom; ?>" name="enseignant_lastname" type="text" class="validate[maxSize[64]]">
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="col-sm-4 control-label"><?php echo $this->lang->line('joinday'); ?></label>
                            <div class="col-sm-7 controls">
                                <div class="input-group input-border">
                                    <span class="input-group-addon no-bd no-bg"><i class="fa fa-calendar"></i></span>
                                    <input id="enseignant_joinday" value="<?php if (isset($record)) echo date("d/m/Y", strtotime($record->dateEngagement)); ?>" name="enseignant_joinday" class="datepicker no-bd validate[required]]" type="text" placeholder="dd/mm/yyyy">
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="col-sm-4 control-label"><?php echo $this->lang->line('tel'); ?></label>
                            <div class="col-sm-7 controls">
                                <input id="enseignant_tel" value="<?php if (isset($record)) echo $record->tel; ?>" name="enseignant_tel" type="text" class="validate[maxSize[32]]">
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="col-sm-4 control-label"><?php echo $this->lang->line('email'); ?></label>
                            <div class="col-sm-7 controls">
                                <input id="enseignant_email" value="<?php if (isset($record)) echo $record->email; ?>" name="enseignant_email" type="text" placeholder="example@gmail.com" class="validate[maxSize[64], custom[email]]">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-sm-4 control-label"><?php echo $this->lang->line('adressedom'); ?></label>
                            <div class="col-sm-7 controls">
                                <textarea id="addresseDomicile" name="addresseDomicile" class="validate[maxSize[128]]" placeholder="<?php echo $this->lang->line('adressedom'); ?>"><?php if (isset($record)) echo $record->addresseDomicile; ?></textarea>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-sm-4 control-label"><?php echo $this->lang->line('esunvacataire'); ?></label>
                            <div class="col-sm-7 controls">
                                <div class="vd_radio radio-success">
                                    <input type="radio" <?php if (isset($record) && $record->isVacataire == "1") echo "checked"; ?> value="1" id="is_vacataire_y" name="is_vacataire">
                                    <label for="is_vacataire_y"> <?php echo $this->lang->line('yes'); ?> </label>
                                    <input type="radio" <?php if (isset($record) && $record->isVacataire == "0") echo "checked"; ?> value="0" id="is_vacataire_n" name="is_vacataire">
                                    <label for="is_vacataire_n"> <?php echo $this->lang->line('no'); ?> </label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div  class="col-xs-6 col-md-4">
                        <div style="padding-left: 15px;" class="form-group">
                            <a href="javascript:" onclick="editPicture()" >
                                <div id="enseignant_imgpreviewcontenair" data-imgFolder = "" style="width: 184px; height: 184px; margin: 0; overflow: hidden;" class="thumbnail">

                                    <img  id="enseignant_img" width="180px" height="180px"  alt="Image !!!" src="<?php if (isset($record) && $record->picture != "") echo base_url() . "dbfiles/enseignant_photo/" . $record->picture; ?>" />

                                </div>
                            </a>
                            <a onclick="enseignant_pictue(this)" data-current-mode="select" style="width:185px; margin-top: 5px;" class="btn btn-primary btn-sm"><i class="fa fa-folder"></i>  <?php echo $this->lang->line('selectpic'); ?></a><br/>
                            <a style="width:185px; margin-top: 5px;" onclick="enseignant_deletePicture()" style="width: 184px;" class="btn btn-warning btn-sm" href="javascript:"> <span class="glyphicon glyphicon-remove"></span>  <?php echo $this->lang->line('deletepic'); ?></a>


                        </div>
                        <div style="padding-left: 15px;" class="vd_radio radio-success">
                            <div class="form-group">

                                <input  <?php if (isset($record) && $record->sexe == "m") echo "checked"; ?> type="radio"  value="m" id="enseignant_sexe_m" name="enseignant_sexe">
                                <label for="enseignant_sexe_m"> <?php echo $this->lang->line('m'); ?></label>

                                <input <?php if (isset($record) && $record->sexe == "f") echo "checked"; ?> type="radio"  value="f" id="enseignant_sexe_f" name="enseignant_sexe">
                                <label for="enseignant_sexe_f"> <?php echo $this->lang->line('f'); ?> </label>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div id="enseignant_general_matiere" class="tab-pane">
                <div class="panel-heading vd_bg-red">
                    <h3 class="panel-title">
                        <?php echo $this->lang->line('insertmatier'); ?> 
                    </h3>
                    <div class="vd_panel-menu">
                        <div class=" menu entypo-icon" onclick="$('#tr_add_enseignant_mat').fadeIn().removeClass('hide')" > <i class="icon-plus2"></i> </div>
                        <div class=" menu entypo-icon smaller-font" data-placement="bottom" data-toggle="tooltip" data-original-title="Refresh" data-action="refresh"> <i class="icon-cog"></i> </div>
                    </div>
                    <!-- vd_panel-menu --> 
                </div>
                <div class="panel-body table-responsive">
                    <table data-totalRow ="0" class="table table-hover" id="dt_enseignant_matiere">
                        <thead>
                            <tr>
                                <th>
                                    <?php echo $this->lang->line('matiere'); ?>
                                </th>
                                <th class="ac">
                                    <?php echo $this->lang->line('tauxhoraire'); ?>
                                </th>
                                <th class="ac">
                                    <?php echo $this->lang->line('action'); ?>
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr id="tr_add_enseignant_mat" class="hide">
                                <td>
                                    <select id="enseignant_matiere_list" placeholder="<?php echo $this->lang->line("matiere"); ?>" class=" width-100 validate[required]">
                                        <option></option>
                                        <?php $rsMatiere->getSelectOption("description"); ?>
                                    </select>
                                </td>
                                <td><input type="text" id="taux_horaire" class="ar validate[required]" /></td>
                                <td class="ac">
                                    <button type="button" onclick="enseignant_matiere_insert_row()" class="btn btn-xs btn-primary"><i class="fa fa-check"></i></button>
                                    <button type="button" onclick="hide_tr_add_pm()" class="btn btn-xs btn-warning"><i class="fa fa-times"></i></button>
                                </td>
                            </tr>
                            <?php
                            if (isset($matiere) && $matiere) {
                                foreach ($matiere as $row) {
                                    ?>
                                    <tr class="matiere-enseigne" data-matiere='<?php echo $row->idMatiere; ?>' data-vh='<?php echo $row->vh ?>' data-th='<?php echo $row->taux; ?>' id="tr_<?php echo $row->idMatiere ?>">
                                        <td><?php echo $row->matiere ?></td>
                                        <td class="ar"><?php echo gl_format_number($row->taux) ?></td>
                                        <td class="ac">
                                            <button onclick="delete_row(this)" type="button" class="btn btn-danger btn-xs"><i class="fa fa-trash-o"></i></button>
                                        </td>
                                    </tr>
                                    <?php
                                }
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="row">
                <div class="col-xs-10 col-md-10 ac">

                </div>
            </div>
        </div>
    </form>
</div>

<link href="<?php echo base_url(); ?>assets/plugins/bootstrap-wysiwyg/css/wysiwyg.css" rel="stylesheet" type="text/css">
<script type="text/javascript" src="<?php echo base_url(); ?>assets/plugins/bootstrap-wysiwyg/js/wysiwyg.js"></script>
<script type="text/javascript" src="<?php echo base_url(); ?>assets/plugins/bootstrap-wysiwyg/js/bwysiwyg.js"></script>

<script type="text/javascript">
                                        var ajax_img_data = null;
                                        jQuery(document).ready(function ($) {
                                            $(".datepicker").datepicker({
                                                language: '<?php echo $this->session->userdata('language'); ?>',
                                                format: 'dd/mm/yyyy',
                                                autoclose: true
                                            });
                                            $('#enseignant_matiere_list').select2();
                                            clear_select2error();
                                            $('#enseignant_demission_motif_text').wysihtml5();
                                            var oTable = $("#dt_enseignant_matiere").dataTable({
                                                "language": {"url": "<?php echo base_url(); ?>assets/plugins/dataTables/language.<?php echo $this->session->userdata('language'); ?>.js"},
                                                "iDisplayLength": 100,
                                                "aLengthMenu": [100, 200],
                                                "sPaginationType": "full_numbers"
                                            });


                                        });

                                        function enseignant_prepare_img_upload() {
                                            if ($("#enseignant_form").attr("data-have-enseignant_profile-picture") != "") {
                                                $("#enseignant_form").attr("data-delete-current-enseignant_profile", "true");
                                            }
                                            var avatarForm = $("#_avatar_form"),
                                                    current_previewer = $("#default_avatar img").clone(),
                                                    caller_previewer = $("#_avatar-setting").attr("data-caller-img-previewer");
                                            ajax_img_data = new FormData(avatarForm[0]);
                                            $("#enseignant_form").fadeIn().removeClass("hide");
                                            $("#enseignant_profile_pic").fadeOut().addClass("hide");
                                            popup_header_footer(false, $("#temp_footer_form").html());
                                            $("#_avatar_img_validate").attr("onclick", "enseignant_prepare_img_upload()");
                                            $("#_avatar_img_cancel").attr("onclick", "enseignant_cancel_pic()");
                                            $("#enseignant_imgpreviewcontenair").empty();
                                            $("#enseignant_imgpreviewcontenair").append(current_previewer);
                                        }

                                        function enseignant_cancel_pic() {
                                            $("#enseignant_form").fadeIn().removeClass("hide");
                                            $("#enseignant_profile_pic").fadeOut().addClass("hide");
                                            popup_header_footer(false, $("#temp_footer_form").html());
                                            $("#_avatar_img_validate").attr("onclick", "enseignant_prepare_img_upload()");
                                            $("#_avatar_img_cancel").attr("onclick", "enseignant_cancel_pic()");
                                        }

                                        function enseignant_pictue(me) {
                                            if ($("#enseignant_profile_pic").attr("data-hascontent") == "yes") {
                                                $("#enseignant_profile_pic").fadeIn().removeClass("hide");
                                                $("#enseignant_form").fadeOut().addClass("hide");
                                                popup_header_footer(false, $("#temp_footer_pic").html());
                                            } else {
                                                try {
                                                    $("#_popup_contenair").addClass("modal-lg");
                                                    // var setpopup = false;
                                                    //var popupCurrentContent="";
                                                    wait();
                                                    $.ajax({
                                                        type: "POST",
                                                        url: "<?php echo base_url(); ?>resourcehumaine/personnel_imgresizer/true",
                                                        data: {
                                                            src_folder: "enseignant_profile",
                                                            avatar_filename: "",
                                                        },
                                                        success: function (data) {
                                                            result = isjson(data);
                                                            unwait();
                                                            if (result) {

                                                                var content = $("#_popup_modal").html();
                                                                $("#enseignant_profile_pic").empty();
                                                                $("#enseignant_profile_pic").html(result.view);
                                                                $("#enseignant_profile_pic").attr("data-hascontent", "yes");

                                                                $("#enseignant_profile_pic").fadeIn().removeClass("hide");
                                                                $("#enseignant_form").fadeOut().addClass("hide");
                                                                $("#temp_footer_form").html($("#_popup_footer").html());

                                                                footer = (typeof result.footer == 'undefined') ? null : result.footer;

                                                                popup_header_footer(false, footer);

                                                                $("#_avatar_img_cancel").attr("onclick", "enseignant_cancel_pic()");
                                                                $("#_avatar_img_validate").attr("onclick", "enseignant_prepare_img_upload()");
                                                                $("#temp_footer_pic").html(footer);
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

                                        function enseignant_deletePicture() {
                                            ajax_img_data = null;
                                            $("#enseignant_imgpreviewcontenair img").attr("src", "");
                                            if ($("#enseignant_form").attr("data-have-enseignant_profile-picture") != "") {
                                                $("#enseignant_form").attr("data-delete-current-enseignant_profile", "true");
                                            }

                                        }

                                        function upload_picture(code) {
                                            if ($("#enseignant_form").attr("data-delete-current-enseignant_profile") == "true") {
                                                wait();
                                                $.ajax({
                                                    url: "<?php echo base_url(); ?>resourcehumaine/enseignant_profile_delete",
                                                    type: "post",
                                                    async: false,
                                                    data: {
                                                        target: code,
                                                        picture: $("#enseignant_form").attr("data-have-enseignant_profile-picture")
                                                    },
                                                    success: function (data) {
                                                        unwait();
                                                        result = isjson(data);
                                                        if (result) {
                                                            $("#enseignant_form").attr("data-have-enseignant_profile-picture", "");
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
                                                            url: "<?php echo base_url(); ?>resourcehumaine/enseignant_upload_photo",
                                                            type: "post",
                                                            async: false,
                                                            data: ajax_img_data,
                                                            processData: false,
                                                            contentType: false,
                                                            success: function (data) {
                                                                unwait();
                                                                result = isjson(data);
                                                                if (result) {
                                                                    $("#enseignant_form").attr("data-have-enseignant_profile-picture", result.img_name);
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

                                        function update_enseignant_picture(target, pic) {
                                            wait();
                                            $.ajax({
                                                url: "<?php echo base_url(); ?>resourcehumaine/enseignant_update_profile",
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
                                                        $("#enseignant_form").attr("data-have-enseignant_profile-picture", result.img_name);
                                                    }
                                                }
                                            });
                                        }

                                        function conf_enseignant_update() {
                                            if ($("#frm_enseignant").validationEngine("validate")) {
                                                confirmbox("enseignant_update()");
                                            }
                                        }

                                        function enseignant_update() {
                                            upload_picture($("#recordID").val());
                                            wait();
                                            $.ajax({
                                                type: "POST",
                                                data: {
                                                    target_code: $("#recordID").val(),
                                                    matricule: $("#enseignant_matricule").val(),
                                                    nom: $("#enseignant_firstname").val(),
                                                    prenom: $("#enseignant_lastname").val(),
                                                    sexe: $("input[name=enseignant_sexe]:checked").val(),
                                                    dateEngagement: $("#enseignant_joinday").val(),
                                                    email: $("#enseignant_email").val(),
                                                    tel: $("#enseignant_tel").val(),
                                                    picture: $("#enseignant_form").attr("data-have-enseignant_profile-picture"),
                                                    addresseDomicile: $("#addresseDomicile").val(),
                                                    matiere: enseignant_get_matiere_enseigne(),
                                                    isVacataire: $("input[name=is_vacataire]:checked").val()
                                                },
                                                url: "<?php echo base_url() . "resourcehumaine/enseignant_update"; ?>",
                                                success: function (data) {
                                                    result = isjson(data);
                                                    unwait();
                                                    if (result) {
                                                        switch ($.trim(result.status)) {
                                                            case "success":
                                                                notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");
                                                                ajaxview('<?php echo base_url(); ?>resourcehumaine/enseignant_maj');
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

                                        function conf_save_enseignant() {
                                            if ($("#frm_enseignant").validationEngine("validate")) {
                                                confirmbox("save_enseignant()");
                                            }
                                        }

                                        function save_enseignant() {
                                            var sexe = (typeof ($("input[name=enseignant_sexe]:checked").val()) == 'undefined') ? "m" : $("input[name=enseignant_sexe]:checked").val();
                                            wait();
                                            $.ajax({
                                                type: "POST",
                                                data: {
                                                    matricule: $("#enseignant_matricule").val(),
                                                    nom: $("#enseignant_firstname").val(),
                                                    prenom: $("#enseignant_lastname").val(),
                                                    sexe: sexe,
                                                    dateEngagement: $("#enseignant_joinday").val(),
                                                    email: $("#enseignant_email").val(),
                                                    tel: $("#enseignant_tel").val(),
                                                    picture: $("#enseignant_form").attr("data-have-enseignant_profile-picture"),
                                                    addresseDomicile: $("#addresseDomicile").val(),
                                                    matiere: enseignant_get_matiere_enseigne(),
                                                    isVacataire: $("input[name=is_vacataire]:checked").val()
                                                },
                                                url: "<?php echo base_url() . "resourcehumaine/enseignant_save"; ?>",
                                                success: function (data) {
                                                    unwait();
                                                    result = isjson(data);
                                                    if (result) {
                                                        switch ($.trim(result.status)) {
                                                            case "success":
                                                                var t = result.target;
                                                                notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");
                                                                upload_picture(result.target);

                                                                if ($("#enseignant_form").attr("data-have-enseignant_profile-picture") != "") {
                                                                    update_enseignant_picture(t, $("#enseignant_form").attr("data-have-enseignant_profile-picture"));
                                                                }
                                                                ajaxview('<?php echo base_url(); ?>resourcehumaine/enseignant_maj');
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

                                        function show_demission_form(me) {
                                            $("#enseignant_form").fadeOut().addClass("hide");
                                            $("#enseignant_demission_form").fadeIn().removeClass("hide");
                                            $("#temp_footer_form").html($("#_popup_footer").html());
                                            var footer = '<button class="btn btn-primary" onclick="conf_demission()"><?php echo $this->lang->line('save'); ?></button>';
                                            popup_header_footer(false, footer);
                                        }

                                        function close_enseignant_demission_form() {
                                            $("#enseignant_demission_form").fadeOut().addClass("hide");
                                            $("#enseignant_form").fadeIn().removeClass("hide");
                                            popup_header_footer(false, $("#temp_footer_form").html());
                                        }

                                        function conf_demission() {
                                            if ($("#enseignant_demission_date").validationEngine("validate")) {
                                                confirmbox("ajax_demission()");
                                            }
                                        }

                                        function ajax_demission() {
                                            wait();
                                            $.ajax({
                                                type: "POST",
                                                data: {
                                                    target_code: $("#recordID").val(),
                                                    motif: $("#enseignant_demission_motif_text").val(),
                                                    date: $("#enseignant_demission_date").val(),
                                                },
                                                url: "<?php echo base_url() . "resourcehumaine/enseignant_demission_save"; ?>",
                                                success: function (data) {
                                                    unwait();
                                                    result = isjson(data);
                                                    if (result) {
                                                        switch ($.trim(result.status)) {
                                                            case "success":
                                                                notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");
                                                                ajaxview('<?php echo base_url(); ?>resourcehumaine/enseignant_maj');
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


                                        function hide_tr_add_pm() {
                                            $('#tr_add_enseignant_mat').fadeOut().addClass('hide');
                                        }

                                        function enseignant_matiere_insert_row() {
                                            if (!$('#volumehoraire').validationEngine("validate") || !$('#taux_horaire').validationEngine("validate") || !$('#enseignant_matiere_list').validationEngine("validate")) {
                                                return 0;
                                            }
                                            var tr = 'tr_' + $("#enseignant_matiere_list").val();
                                            if ($("#" + tr).length) {
                                                notify("<?php echo $this->lang->line('row_exist'); ?>", null, "warning");
                                                return 0;
                                            }
                                            var oTable = $("#dt_enseignant_matiere").dataTable();
                                            var a = oTable.fnAddData([
                                                '<td>' + $("#enseignant_matiere_list option:selected").text() + '</td>',
                                                '<td><div class="ar width-100">' + accounting.formatNumber($('#taux_horaire').val(), 2) + '</div></td>',
                                                '<td><div class="ac width-100"><button onclick="delete_row(this)" type="button" class="btn btn-danger btn-xs"><i class="fa fa-trash-o"></i></button></div></td>'
                                            ], 1);
                                            $(oTable.fnGetNodes(a)).attr("id", tr).attr("data-matiere", $("#enseignant_matiere_list ").val()).attr("data-vh", $("#volumehoraire").val()).attr("data-th", $('#taux_horaire').val()).addClass("matiere-enseigne");
                                            hide_tr_add_pm();
                                        }

                                        function delete_row(me) {
                                            var oTable = $("#dt_enseignant_matiere").DataTable();
                                            oTable.row($(me).parents("tr"))
                                                    .remove()
                                                    .draw();
                                        }

                                        function enseignant_get_matiere_enseigne() {
                                            var rows = '[', firstime = true;
                                            $("#dt_enseignant_matiere .matiere-enseigne").each(function () {
                                                var str = '';
                                                if (firstime) {
                                                    firstime = false;
                                                    str = ''
                                                } else {
                                                    firstime = false;
                                                    str = ','
                                                }
                                                rows += str + '{"matiere":"' + $(this).attr("data-matiere") + '","th":"' + accounting.unformat($(this).attr("data-th")) + '"}';
                                            });
                                            return rows + ']';
                                        }


</script>