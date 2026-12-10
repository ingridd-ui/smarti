<script type="text/javascript" src="<?php echo base_url(); ?>assets/plugins/jquery-upload/jquery.upload-<?php echo $this->session->userdata('language'); ?>.js"></script>
<style>
    .tab-pane{
        min-height:320px;
    }

    .form-actions{
        background: #E5E5E5;
        margin: -10px;
    }

    #option_panel .form-wizard .nav > li > a {
        padding: 7px;
    }



</style>
<div class="vd_head-section clearfix"><!-- header start -->
    <div class="vd_panel-header">
        <ul class="breadcrumb">
            <li><a href="javascript:" onclick="ajaxview('<?php echo base_url(); ?>gestionetudiant/home')"><span class="fa fa-home"></span> <?php echo $this->lang->line('gestion_etudiant'); ?></a> </li>
            <li class="active"><span class="fa fa-play"></span>  <?php echo $this->lang->line('majinscription'); ?></li>
        </ul>

        <div class="vd_panel-menu hidden-sm hidden-xs" data-intro="<strong>Expand Control</strong><br/>To expand content page horizontally, vertically, or Both. If you just need one button just simply remove the other button code." data-step=5  data-position="left">
            <div data-action="remove-navbar" onclick="koriss_removeNavbar()" data-original-title="Remove Navigation Bar Toggle" data-toggle="tooltip" data-placement="bottom" class="remove-navbar-button menu"> <i class="fa fa-arrows-h"></i> </div>
            <div data-action="remove-header" onclick="koriss_removeHeader()" data-original-title="Remove Top Menu Toggle" data-toggle="tooltip" data-placement="bottom" class="remove-header-button menu"> <i class="fa fa-arrows-v"></i> </div>
            <div data-action="fullscreen" onclick="koriss_fullscreen()" data-original-title="Remove Navigation Bar and Top Menu Toggle" data-toggle="tooltip" data-placement="bottom" class="fullscreen-button menu"> <i class="glyphicon glyphicon-fullscreen"></i> </div>
        </div>
    </div>
</div><!-- header end -->

<div class="vd_content-section clearfix"> <!-- Main content start -->
    <h1 class="page-title">
        <i class="fa fa-bars"></i> <?php echo $this->lang->line('majinscription'); ?>
    </h1>
    <form data-targetyear="" data-have-profile-picture="no" data-delete-current-profile="false" data-current-target="" id="form_maj_etudiant" data-current-step="0" class="form-horizontal">
        <div class="row">
            <div class="col-md-12">
                <div id="inscription_steps" data-target="00" class="panel widget light-widget panel-bd-top">
                    <div class="panel-heading bordered">
                        <h3 class="panel-title"> <span class="menu-icon"> <i class="fa fa-magic"></i> </span><?php echo $this->lang->line('majinscription'); ?></h3>
                        <div class="vd_panel-menu">
                            <div  class="menu entypo-icon"  onclick="ajaxview('<?php echo base_url(); ?>gestionetudiant/etudiant_maj')" > <i class="fa fa-refresh"></i> </div>
                            <div data-redirect-link="<?php echo base_url(); ?>gestionetudiant/home" data-window-type="flatdiv" data-title="<?php echo $this->lang->line('insprocess'); ?>" class="menu entypo-icon forbiden"> <i class="fa fa-minus"></i> </div>
                            <div  data-redirect-link="<?php echo base_url(); ?>gestionetudiant/home" onclick="closewindow(this)" class="menu entypo-icon"> <i class="fa fa-times"></i> </div>
                        </div>
                    </div>
                    <div class="panel-body-list">

                        <div class="form-wizard condensed" id="wizard-3">
                            <ul class="nav nav-pills nav-justified">
                                <li id="step_header_0" class="active"><a href="javascript:" onclick="move_step_to(0)">
                                        <div class="menu-icon"> 0 </div>
                                        <?php echo $this->lang->line('parameter'); ?> </a></li>
                                <li id="step_header_1"  class=""><a  href="javascript:" >
                                        <div class="menu-icon"> 1 </div>
                                        <?php echo $this->lang->line('identite'); ?> </a></li>
                                <li id="step_header_2"  class=""><a href="javascript:" >
                                        <div class="menu-icon"> 2 </div>
                                        <?php echo $this->lang->line('responsable'); ?> </a></li>
                                <li id="step_header_3"  class=""><a  href="javascript:">
                                        <div class="menu-icon"> 3 </div>
                                        <?php echo $this->lang->line('document'); ?> </a></li>
                                <li id="step_header_4"  class=""><a  href="javascript:">
                                        <div class="menu-icon"> 4 </div>
                                        <?php echo $this->lang->line('cursus'); ?> </a></li>
                                <li id="step_header_5" class=""><a href="javascript:">
                                        <div class="menu-icon"> 5 </div>
                                        <?php echo $this->lang->line('confirm'); ?> </a></li>
                            </ul>
                            <div  class="tab-content no-bd pd-10">
                                <div id="majetudiant_step_0" style="min-height:340px;"  class="tab-pane active">
                                    <div class="row">
                                        <div class="col-md-3">
                                            <label class="control-label"> <input type="checkbox" id="para_ck_matricule" onchange="maj_ins_change_para_state(this)" /> <?php echo $this->lang->line("matricule"); ?></label>
                                            <div class="controls">
                                                <input disabled type="text" id="maj_etud__para_matricule" placeholder="<?php echo $this->lang->line("matricule"); ?>">
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <label class="control-label"><?php echo $this->lang->line("annee"); ?></label>
                                            <div class="controls">
                                                <select id="maj_etud__previewyear" placeholder="<?php echo $this->lang->line('anneescholaire'); ?>" class="width-100">
                                                    <?php $rsAnnee->getSelectOption("description"); ?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <label class="control-label"><?php echo $this->lang->line("filiere"); ?></label>
                                            <div class="controls">
                                                <select id="maj_etud__filiere_search" class="width-100">
                                                    <option></option>
                                                    <?php $rsfiliere->getSelectOption("description"); ?>
                                                </select> 
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <label class="control-label"><?php echo $this->lang->line("niveau"); ?></label>
                                            <div class="controls">
                                                <select id="maj_etud__niveau_search" class="width-100">
                                                    <option></option>
                                                    <?php $rsniveau->getSelectOption("description"); ?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-1">
                                            <label class="control-label"></label>
                                            <div class="controls">
                                                <button onclick="maj_etud__search()" type="button" class="btn btn-primary" ><i class="fa fa-search"></i></button>
                                            </div>
                                        </div>
                                    </div>
                                    <hr/>
                                    <div style="margin-top: -10px; margin-right: -10px; margin-left: -10px; padding-top: 10px; min-height: 300px;" id="search_result" class="row table-responsive">
                                        <table id="dt_list_etud_for_maj" class="table table-hover" >
                                            <thead>
                                                <tr>
                                                    <th class="ac" style="max-width:30px;">#</th>
                                                    <th><?php echo $this->lang->line('matricule'); ?></th>
                                                    <th><?php echo $this->lang->line('firstname') . " & " . $this->lang->line('lastname'); ?></th>
                                                    <th><?php echo $this->lang->line('tel'); ?></th>
                                                    <th class="ac" style="max-width:20px;"></th>
                                                </tr>
                                            </thead>
                                        </table>
                                    </div>
                                </div>
                                <div id="majetudiant_step_1" style="min-height:340px;" class="tab-pane">
                                    <div class="row">
                                        <div class="col-xs-12 col-sm-6 col-md-8">
                                            <div class="form-group">
                                                <label class="col-sm-4 control-label"><?php echo $this->lang->line('matricule'); ?></label>
                                                <div class="col-sm-7 controls">
                                                    <input id="etud_matricule" class="validate[required, funcCall[validate_matricule], maxSize[32]]" name="matricule" type="text">
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="col-sm-4 control-label"><?php echo $this->lang->line('ine'); ?></label>
                                                <div class="col-sm-7 controls">
                                                    <input id="etud_ine" class="validate[maxSize[32]]" name="ine" type="text" maxlength="32" placeholder="<?php echo $this->lang->line('ine'); ?>">
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="col-sm-4 control-label"><?php echo $this->lang->line('firstname'); ?></label>
                                                <div class="col-sm-7 controls">
                                                    <input id="etud_firstname" class="validate[required, maxSize[32]]" name="etud_firstname" type="text">
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="col-sm-4 control-label"><?php echo $this->lang->line('lastname'); ?></label>
                                                <div class="col-sm-7 controls">
                                                    <input id="etud_lastname" name="etud_lastname" type="text" class="validate[maxSize[64]]">
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="col-sm-4 control-label"><?php echo $this->lang->line('birthday'); ?></label>
                                                <div class="col-sm-7 controls">
                                                    <div class="input-group input-border"> 
                                                        <span class="input-group-addon no-bd no-bg"><i class="fa fa-calendar"></i></span>
                                                        <input id="etud_birthday" name="etud_birthday" class="datepicker no-bd validate[required]]" type="text" placeholder="dd/mm/yyyy">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="col-sm-4 control-label"><?php echo $this->lang->line('birthplace'); ?></label>
                                                <div class="col-sm-7 controls">
                                                    <input id="etud_birthplace" name="etud_birthplace" type="text" class="validate[maxSize[32]]">
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="col-sm-4 control-label"><?php echo $this->lang->line('nationalite'); ?></label>
                                                <div class="col-sm-7 controls">
                                                    <select id="nationalite" class="width-100" placeholder="<?php echo $this->lang->line('nationalite'); ?>">
                                                        <option></option>
                                                        <?php $nationalite->getSelectOption("description"); ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="col-sm-4 control-label"><?php echo $this->lang->line('tel'); ?></label>
                                                <div class="col-sm-7 controls">
                                                    <input id="etud_tel" name="etud_tel" type="text" class="validate[maxSize[32]]">
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="col-sm-4 control-label"><?php echo $this->lang->line('email'); ?></label>
                                                <div class="col-sm-7 controls">
                                                    <input id="etud_email" name="etud_email" type="text" placeholder="example@gmail.com" class="validate[maxSize[64], custom[email]]">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-xs-6 col-md-4">
                                            <div style="padding-left: 15px;" class="form-group">
                                                <a href="javascript:" onclick="etudiant_imgresizer()" >
                                                    <div id="user_imgpreviewcontenair" data-imgFolder = "" style="width: 184px; height: 184px; margin: 0; overflow: hidden;" class="thumbnail">
                                                        <img id="etud_img" width="180px" height="180px"  alt="Image !!!" src="" />
                                                    </div>
                                                </a>
                                                <a onclick="etudiant_imgresizer(this)" data-current-mode="select" style="width:185px; margin-top: 5px;" class="btn btn-primary btn-sm"><i class="fa fa-folder"></i>  <?php echo $this->lang->line('selectpic'); ?></a><br/>
                                                <a style="width:185px; margin-top: 5px;" onclick="deletePicture()" style="width: 184px;" class="btn btn-warning btn-sm" href="javascript:"> <span class="glyphicon glyphicon-remove"></span>  <?php echo $this->lang->line('deletepic'); ?></a>
                                            </div>
                                            <div style="padding-left: 15px;" class="vd_radio radio-success">
                                                <div class="form-group">
                                                    <input type="radio" checked value="m" id="etud_sexe_m" name="etud_sexe">
                                                    <label for="etud_sexe_m"> <?php echo $this->lang->line('m'); ?></label>
                                                    <input type="radio"  value="f" id="etud_sexe_f" name="etud_sexe">
                                                    <label for="etud_sexe_f"> <?php echo $this->lang->line('f'); ?> </label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div id="majetudiant_step_2" style="min-height:340px;" class="tab-pane">
                                    <div class="row">
                                        <div class="col-xs-12 col-sm-6 col-md-8">
                                            <div class="form-group">
                                                <label class="col-sm-4 control-label"><?php echo $this->lang->line('firstname') . " & " . $this->lang->line('lastname'); ?></label>
                                                <div class="col-sm-7 controls">
                                                    <input id="res_name" name="res_name" type="text" class="validate[maxSize[64]]">
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="col-sm-4 control-label"><?php echo $this->lang->line('occupation'); ?></label>
                                                <div class="col-sm-7 controls">
                                                    <input id="res_occupation" name="res_occupation" type="text" class="validate[maxSize[24]]">
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="col-sm-4 control-label"><?php echo $this->lang->line('relationship'); ?></label>
                                                <div class="col-sm-7 controls">
                                                    <input id="res_relationship" name="res_relationship" type="text" class="validate[maxSize[16]]">
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="col-sm-4 control-label"><?php echo $this->lang->line('email'); ?></label>
                                                <div class="col-sm-7 controls">
                                                    <input id="res_email" name="res_email" type="text" class="validate[maxSize[64], custom[email]]">
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="col-sm-4 control-label"><?php echo $this->lang->line('tel'); ?></label>
                                                <div class="col-sm-7 controls">
                                                    <input id="res_tel" name="res_tel" type="text" class="validate[maxSize[32]]">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-xs-6 col-md-4">
                                            <div class="form-group">
                                                <textarea id="res_addr" name="res_addr" class="width-90 validate[maxSize[128]]" style="height:250px;"  placeholder="<?php echo $this->lang->line('adressedom'); ?>"></textarea>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div id="majetudiant_step_3" class="tab-pane">
                                    <div style="margin:0;" class="row">
                                        <div class="col-md-6">
                                            <div style="margin-bottom:0;" class="panel widget light-widget panel-bd-left">
                                                <div style="padding:5px 15px;" class="panel-body">
                                                    <div class="thumbnail" style="overflow-y: auto; overflow-x: hidden; margin-bottom: 0px; width: 100%; height: 350px; padding: 10px 20px 20px; margin-top: -10px; ">
                                                        <div class="label-wrapper">
                                                            <label class="control-label"><?php echo $this->lang->line('documenttype'); ?> <span class="vd_red">*</span></label>
                                                        </div>
                                                        <div class="form-inline">
                                                            <select class="width-80" class="" id="documenttype">
                                                                <?php $documenttype->getSelectOption("description"); ?>
                                                            </select>
                                                            <div id="advancedUpload" title="<?php echo $this->lang->line('selectfile'); ?>" data-preview="no" class="btn-sm" style="margin-bottom:20px"><i class=" fa fa-file"></i></div>
                                                        </div>  
                                                        <div style="display: none;" class="ajax-file-upload-green" id="startUpload">Save (Enregistrer)</div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div style="margin-bottom:0;" class="panel widget light-widget panel-bd-left">

                                                <div style="padding:5px 15px;" class="panel-body">
                                                    <div class="thumbnail" style="overflow-y: auto; overflow-x: hidden; margin-bottom: 0px; width: 100%; height: 350px; padding: 10px 20px 20px; margin-top: -10px; ">
                                                        <table data-on-deleting-row="" id="list_availabledoc" class="table table-hover">
                                                            <tbody>

                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div id="majetudiant_step_4" style="min-height:340px;"  class="tab-pane">
                                    <div class="panel panel-default">
                                        <div class="panel-heading"><strong><?php echo $this->lang->line('cursusacad'); ?>:</strong> <?php echo $this->lang->line('repecteordrchono'); ?> </div>
                                        <table id="tbl_cursus_academique" class="table table-bordered table-hover">
                                            <thead>
                                                <tr>
                                                    <th><?php echo $this->lang->line('anneeacademique'); ?></th><th style="width:25%"><?php echo $this->lang->line('nivann'); ?></th><th style="width:35%"><?php echo $this->lang->line('filièreformation'); ?></th><th style="width:15%"><?php echo $this->lang->line('resultat'); ?></th>
                                                    <th><button title="Inserer ligne" onclick="fct_inserer_cursus_row()" type="button" class="btn btn-sm btn-primary"><i class="fa fa-plus-square"></i></button></th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                <div id="majetudiant_step_5" style="min-height:340px;"  class="tab-pane">
                                    <div class="panel widget panel-bd-left light-widget">
                                        <div class="panel-body">
                                            <h2 class="font-light aj"> <?php echo $this->lang->line('conf_msg_saving') . " <span id='year_maj_etud_des' class='vd_googleplus'></span>"; ?></h2>
                                            <br/>
                                            <h2 class="font-light aj"><?php echo $this->lang->line('conf_msg_no_error_found'); ?></h2>
                                            <br/>
                                            <h2 class="font-light aj">
                                                <?php echo $this->lang->line('conf_clik_to_save'); ?>
                                                <?php echo $this->lang->line('rediirect_option'); ?>
                                                <input data-on-text="<?php echo $this->lang->line('yes'); ?>"  
                                                       data-off-text=" <?php echo $this->lang->line('no'); ?>" 
                                                       name="rediirect_option" type="checkbox" 
                                                       data-wrapper-class="success"
                                                       data-size="small" data-rel="switch"
                                                       id="rediirect_option"
                                                       />
                                            </h2>
                                        </div>
                                    </div>
                                </div>

                                <div class="form-actions wizard mgtp-20">
                                    <div class="row mgbt-xs-0">
                                        <div class="col-xs-6"> <a href="javascript:" id="btn_incript_step_prevews" onclick="move_step_to($('#form_maj_etudiant').attr('data-current-step') - 1)" class="btn vd_btn prev"><span class="menu-icon"><i class="fa fa-fw fa-chevron-circle-left"></i></span><?php echo $this->lang->line('previous'); ?></a> </div>
                                        <div class="col-xs-6 text-right"> <a href="javascript:" id="btn_incript_step_next" onclick="move_step_to($('#form_maj_etudiant').attr('data-current-step') * 1 + 1)" class="btn vd_btn next"><?php echo $this->lang->line('next'); ?> <span class="menu-icon"><i class="fa fa-fw fa-chevron-circle-right"></i></span></a></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Panel Widget --> 
            </div>
            <!-- col-md-12 --> 
        </div>
    </form>   
</div> <!-- Main content end -->
<script type="text/javascript">

    var ajax_img_data = null;

    function prepare_img_upload() {

        var avatarForm = $("#_avatar_form"),
                current_previewer = $("#default_avatar img").clone(),
                caller_previewer = $("#_avatar-setting").attr("data-caller-img-previewer");
        ajax_img_data = new FormData(avatarForm[0]);
        $("#user_imgpreviewcontenair").empty();
        $("#user_imgpreviewcontenair").append(current_previewer);
        closepopupform()
    }

    $(document).ready(function () {
        $("#form_maj_etudiant").validationEngine("attach", {scroll: false});
        if (!skipreadyfunction) {

            var oTable = $("#dt_list_etud_for_maj").dataTable({
                "language": {"url": "<?php echo base_url(); ?>assets/plugins/dataTables/language.<?php
                                                echo $this->session->userdata('language');
                                                ;
                                                ?>.js"},
                "iDisplayLength": 5,
                "aLengthMenu": [5, 10, 15, 25, 50, 100],
                "sPaginationType": "full_numbers"
            });

            $("#rediirect_option").bootstrapSwitch();

            $("select").select2();
            clear_select2error();

            $(".datepicker").datepicker({
                language: '<?php echo $this->session->userdata('language'); ?>',
                format: 'dd/mm/yyyy',
                autoclose: true
            });

            var uploadObj = $("#advancedUpload").uploadFile({
                url: "<?php echo base_url() ?>gestionetudiant/upload_etudiant_files",
                multiple: false,
                autoSubmit: false,
                fileName: "myfile",
                showStatusAfterSuccess: false
            });

            $("#startUpload").click(function ()
            {
                uploadObj.startUpload();
            });
        }
    });

    skipreadyfunction = true;
    
    function fct_inserer_cursus_row(){
        $('#tbl_cursus_academique').append(
                '<tr>' +
                    '<td><input type="text" name="cursus_annee" class="cursus_annee validate[required]" /></td>' +
                    '<td><input type="text" name="cursus_niveau" class="cursus_niveau validate[required]" /></td>' +
                    '<td><input type="text" name="cursus_filiere" class="cursus_filiere validate[required]" /></td>' +
                    '<td><input type="text" name="cursus_resultat" class="cursus_resultat validate[required]" /></td>' +
                    '<td><button type="button" onclick="tbl_remove_row(this)" class="btn btn-sm btn-warning"><i class="fa fa-times"></i></button></td>'+
                '</tr>');
    }
    
    function get_lst_cursus(){
        var rows = '[', firstime = true;
        $("#tbl_cursus_academique .cursus_annee").each(function () {
            tr = $(this).parents('tr');
            var str = '';
            if (firstime) {
                firstime = false;
                str = ''
            } else {
                firstime = false;
                str = ','
            }
            rows += str + '{"annee":"' + $(tr).find('.cursus_annee').val() + '","niveau":"' + $(tr).find('.cursus_niveau').val() + '","filiere":"' + $(tr).find('.cursus_filiere').val() + '","resultat":"'+ $(tr).find('.cursus_resultat').val() +'"}';
        });
        return rows + ']';
    }
    
    function tbl_remove_row(me){
        $(me).parents('tr').remove();
    }
    
    function conf_delete_cursus(me){
        confirmbox('delete_cursus("#'+ $(me).attr('id') +'")');
    }
    
    function delete_cursus(me) {
         var re = "";
        $.ajax({
            type: "POST",
            async: false,
            data: {
                id: $(me).attr('data-id'),
            },
            url: "<?php echo base_url() . 'gestionetudiant/etudiant_maj_delete_cursus'; ?>",
            success: function (data) {
                result = isjson(data);
                if (result) {
                    notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");
                    tbl_remove_row(me);
                } else {
                    notify("<?php echo $this->lang->line('jsserverencountererror'); ?>", null, "error");
                }
            }
        });
        return re;
    }
    
    
    function validate_matricule() {
        if (ajax_validate_matricule()== "exist") {
            return "<?php echo $this->lang->line('mat_exist'); ?>";
        }
    }
    
    function ajax_validate_matricule() {
         var re = "";
        $.ajax({
            type: "POST",
            async: false,
            data: {
                etudiant: $("#dt_list_etud_for_maj input[type=radio]:checked").val(),
                matricule: $("#etud_matricule").val()
            },
            url: "<?php echo base_url() . 'gestionetudiant/validate_matricule_etudiant'; ?>",
            success: function (data) {
                result = isjson(data);
                if (result) {
                    re = result.status;
                } else {
                    notify("<?php echo $this->lang->line('jsserverencountererror'); ?>", null, "error");
                }
            }
        });
        return re;
    }
    
    function maj_ins_change_para_state(me) {
        $('#maj_etud__para_matricule').val('');
        if ($(me).is(':checked')) {
            $('#maj_etud__para_matricule').prop('disabled', false);
            $('#maj_etud__previewyear').prop('disabled', true);
            $('#maj_etud__filiere_search').prop('disabled', true);
            $('#maj_etud__niveau_search').prop('disabled', true);
        } else {
            $('#maj_etud__para_matricule').prop('disabled', true);
            $('#maj_etud__previewyear').prop('disabled', false);
            $('#maj_etud__filiere_search').prop('disabled', false);
            $('#maj_etud__niveau_search').prop('disabled', false);
        }
    }

    function maj_etud__search() {
        try {
            var oTable = $("#dt_list_etud_for_maj").dataTable();
            oTable.fnClearTable();
            wait();
            $.ajax({
                url: "<?php echo base_url(); ?>gestionetudiant/etudiant_get_list",
                type: "post",
                data: {
                    matricule: $("#maj_etud__para_matricule").val(),
                    annee: $("#maj_etud__previewyear").val(),
                    filiere: $("#maj_etud__filiere_search").val(),
                    niveau: $("#maj_etud__niveau_search").val(),
                },
                success: function (data) {
                    result = isjson(data);
                    unwait();
                    if (result) {
                        if ($.trim(result.status) == "success") {
                            var n = result.records.length, i = 0;
                            for (i = 0; i < n; i++) {
                                var a = oTable.fnAddData([
                                    '<td><div class="ac width-100"> ' + (i + 1) + '</div></td>',
                                    '<td>' + result.records[i].matricule + '</td>',
                                    '<td>' + result.records[i].nompren + '</td>',
                                    '<td>' + result.records[i].tel + '</td>',
                                    '<td>\
                                        <div class="ac width-100"> <input value="' + result.records[i].id + '"  type="radio" name="maj_radio_etudiant" /></div>\
                                    </td>'
                                ]);
                            }
                        } else {
                            notify("<?php echo $this->lang->line('notfoundetudiant'); ?>", null, "warning");
                        }
                    } else {
                        notify("<?php echo $this->lang->line('jsserverencountererror'); ?>", null, "error");
                    }
                }
            });
        } catch (err) {
            notify("<?php echo $this->lang->line('jsfailend'); ?> : " + err, null, "error");
            unwait();
        }
    }

    function edit_get_etudiant_detail() {
        try {
            if (!$("#dt_list_etud_for_maj input[type=radio]:checked").length) {
                notify("<?php echo $this->lang->line('please_select_etudiant'); ?>", null, "warning");
                return 0;
            }
            var target = $("#dt_list_etud_for_maj input[type=radio]:checked").val();

            $("#form_maj_etudiant").attr("data-current-target", target);
            $("#user_imgpreviewcontenair").empty();

            $("#previewschool").select2("val", "");
            $("#etud_currentlevel").select2("val", "");
            $("#nivomaj_etud").select2("val", "");

            $("#form_maj_etudiant").attr("data-have-profile-picture", "no");

            $("#list_availabledoc tbody, #tbl_cursus_academique tbody").empty();
            wait();
            $.ajax({
                url: "<?php echo base_url(); ?>gestionetudiant/etudiant_maj_get_detail",
                type: "post",
                data: {
                    id: target
                },
                success: function (data) {
                    result = isjson(data);
                    unwait();
                    if (result) {
                        if ($.trim(result.status) == "success") {
                            var rs = result.etudiant;
                            $("#etud_matricule").val(rs.matricule);
                            $("#etud_ine").val(rs.ine);
                            $("#etud_firstname").val(rs.nom);
                            $("#etud_lastname").val(rs.prenom);
                            $("#etud_birthday").val(date_format(rs.dateNaiss));
                            $("#etud_birthplace").val(rs.lieuNaiss);
                            $("#etud_email").val(rs.email);
                            $("#etud_tel").val(rs.tel);
                            $("#etud_sexe_" + rs.sexe).trigger("click");

                            $("#res_name").val(rs.nomTuteur);
                            $("#res_tel").val(rs.contactTuteur);
                            $("#res_relationship").val(rs.lienParente);
                            $("#res_email").val(rs.emailTuteur);
                            $("#res_occupation").val(rs.occupationTuteur);
                            $("#res_addr").val(rs.adresseDomicile);

                            $("#nationalite").select2("val", rs.idNation);

                            if (result.rsDoc) {
                                var tbody = '';
                                var n = result.rsDoc.length;
                                for (i = 0; i < n; i++) {
                                    tbody += '<tr id="_doctype_' + result.rsDoc[i].idDocument + '" ><td>' + result.rsDoc[i].document + '</td>\n\
                                                    <td><a title="<?php echo $this->lang->line('downloadfile'); ?>" href="<?php echo base_url(); ?>gestionetudiant/etudiant_document_download/' + result.rsDoc[i].fName + '" class="btn btn-primary btn-xs" ><i class="fa fa-download"></i></a>\n\
                                                        <button onclick="conf_delete_doc_etud(this)" id="btn_del_etud_doc_' + i + '" data-iddoc="' + result.rsDoc[i].idDocument + '" title="<?php echo $this->lang->line('deletefile'); ?>" class="btn btn-danger btn-xs" type="button"><i class="fa fa-times"></i></button></td></tr>"';
                                }

                                $("#list_availabledoc tbody").append(tbody);
                            }
                            
                            
                            if (result.cursus) {
                                var tbody = '';
                                var n = result.cursus.length;
                                for (i = 0; i < n; i++) {
                                    tbody +=    '<tr>' +
                                                    '<td>' + result.cursus[i].annee + '</td>' +
                                                    '<td>' + result.cursus[i].niveau + '</td>' +
                                                    '<td>' + result.cursus[i].filiere + '</td>' +
                                                    '<td>' + result.cursus[i].resultat + '</td>' +
                                                    '<td><button id="btn_cursus_' + result.cursus[i].id + '" type="button" data-id="' + result.cursus[i].id + '" onclick="conf_delete_cursus(this)" class="btn btn-sm btn-danger"><i class="fa fa-trash-o"></i></button></td>'+
                                                '</tr>';
                               }

                                $("#tbl_cursus_academique tbody").append(tbody);
                            }
                            
                            if (result.profileimg) {
                                $("#user_imgpreviewcontenair").append(result.profileimg);
                                $("#form_maj_etudiant").attr("data-have-profile-picture", rs.picture);
                            }

                            $("#majetudiant_step_0").removeClass("active");
                            $("#step_header_0").removeClass("active");

                            $("#majetudiant_step_1").addClass("active");
                            $("#step_header_1").addClass("active");

                            $("#form_maj_etudiant").attr("data-current-step", 1);

                        } else {
                            notify("<?php echo $this->lang->line('notfoundetudiant'); ?>", null, "warning");
                        }
                    } else {
                        notify("<?php echo $this->lang->line('jsserverencountererror'); ?>", null, "error");
                    }
                }
            });
        } catch (err) {
            notify("<?php echo $this->lang->line('jsfailend'); ?> : " + err, null, "error");
            unwait();
        }
    }

    function move_step_to(rowIndex) {
        var curr = $("#form_maj_etudiant").attr("data-current-step");
        if (curr * 1 == 0) {
            edit_get_etudiant_detail();
            return 0;
        }

        if (!$("#form_maj_etudiant").validationEngine("validate")) {
            return 0;
        }

        if (rowIndex < 0) {
            rowIndex = 0;
        }

        if (rowIndex * 1 >= 5) {
            $("#btn_incript_step_next").html("<i class='fa fa-save'></i> <?php echo $this->lang->line('finish'); ?> ");
            $("#btn_incript_step_next").attr("class", "btn vd_btn vd_btn-bevel vd_bg-green font-semibold");
        } else {
            $("#btn_incript_step_next").html("<?php echo $this->lang->line('next'); ?><i class='fa fa-fw fa-chevron-circle-right'></i>");
            $("#btn_incript_step_next").attr("class", "btn vd_btn next");
        }

        if (rowIndex > 5) {
            rowIndex = 1;
            conf_save_maj_etud();
            return 0;
        }

        $("#majetudiant_step_" + curr).removeClass("active");
        $("#step_header_" + curr).removeClass("active");

        $("#majetudiant_step_" + rowIndex).addClass("active");
        $("#step_header_" + rowIndex).addClass("active");

        $("#form_maj_etudiant").attr("data-current-step", rowIndex);

    }

    function delete_etudiant_doc() {
        var me = $("#" + $("#list_availabledoc").attr("data-on-deleting-row"));
        try {
            $(me).button("loading");
            $.ajax({
                url: "<?php echo base_url(); ?>gestionetudiant/etudiant_document_delete",
                type: "post",
                data: {
                    idDocument: $(me).attr("data-iddoc"),
                    idEtudiant: $("#form_maj_etudiant").attr("data-current-target")
                },
                success: function (data) {
                    result = isjson(data);
                    $(me).button("reset");
                    if (result) {
                        if ($.trim(result.status) == "success") {
                            $(me).parent().parent().remove();
                            notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");
                        } else {
                            notify("<?php echo $this->lang->line('jsfailend'); ?>", null, "warning");
                        }
                    } else {
                        notify("<?php echo $this->lang->line('jsserverencountererror'); ?>", null, "error");
                    }
                }
            });
        } catch (err) {
            notify("<?php echo $this->lang->line('jsfailend'); ?> : " + err, null, "error");
            $(me).button("reset");
        }
    }

    function conf_delete_doc_etud(me) {
        $("#list_availabledoc").attr("data-on-deleting-row", $(me).attr("id"));
        confirmbox("delete_etudiant_doc()");
    }

    function deletePicture() {
        ajax_img_data = null;
        $("#user_imgpreviewcontenair img").attr("src", "");
        if ($("#form_maj_etudiant").attr("data-have-profile-picture") != "no") {
            $("#form_maj_etudiant").attr("data-delete-current-profile", "true");
        }

    }

     function etudiant_imgresizer(me) {
        try {
            $("#_popup_contenair").addClass("modal-lg");
            // var setpopup = false;
            //var popupCurrentContent="";
            wait();
            $.ajax({
                type: "POST",
                url: "<?php echo base_url() ?>gestionetudiant/etudiant_imgresizer/true",
                success: function (data) {
                    unwait();
                    result = isjson(data);
                    if (result) {
                        $("#_popup_body").empty();
                        $("#_popup_body").append(result.view);
                        footer = (typeof result.footer == 'undefined') ? null : result.footer;
                        popup_header_footer(false, footer);
                        $("#_popup_modal").modal("show");
                        $("#_avatar_img_validate").attr("onclick", "prepare_img_upload()");
                    } else {
                        notify("<?php echo $this->lang->line('jsserverencountererror'); ?>", null, "warning");
                    }
                }
            });
        } catch (err) {
            unwait(err);
        }
    }

    function update_db_picture(code, img_name) {
        $.ajax({
            url: "<?php echo base_url(); ?>gestionetudiant/update_etudiant_img_name",
            type: "post",
            async: false,
            data: {
                target: code,
                value: img_name
            },
            success: function (data) {
                result = isjson(data);
                if (result) {

                }
            }
        });
    }

    function upload_picture(code) {
        if ($("#form_maj_etudiant").attr("data-delete-current-profile") == "true") {
            wait();
            $.ajax({
                url: "<?php echo base_url(); ?>gestionetudiant/etudiant_maj_profile_delete",
                type: "post",
                async: false,
                data: {
                    target: code,
                    picture: $("#form_maj_etudiant").attr("data-have-profile-picture")
                },
                success: function (data) {
                    unwait();
                }
            });
        }

        if (ajax_img_data != null) {
            try {
                if (!!window.FormData) {
                    wait();
                    $.ajax({
                        url: "<?php echo base_url(); ?>gestionetudiant/etudiant_updateprofile",
                        type: "post",
                        async: false,
                        data: ajax_img_data,
                        processData: false,
                        contentType: false,
                        success: function (data) {
                            unwait();
                            result = isjson(data);
                            if (result) {
                                update_db_picture(code, result.img_name);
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

    function conf_save_maj_etud() {
        //if ($("#form_maj_etudiant").validationEngine("validate")) {
            confirmbox("ajax_update_maj_etud()");
        //}
    }

    function ajax_update_maj_etud() {
        try {
            if (!$("#dt_list_etud_for_maj input[type=radio]:checked").length) {
                notify("<?php echo $this->lang->line('please_select_etudiant'); ?>", null, "warning");
                return 0;
            }
            var target = $("#dt_list_etud_for_maj input[type=radio]:checked").val();
            $("#inscription_steps").attr("data-target", target);
            wait();
            $.ajax({
                type: "POST",
                async: false,
                url: "<?php echo base_url(); ?>gestionetudiant/etudiant_maj_update",
                data: {
                    idEtudiant: target,
                    matricule: $("#etud_matricule").val(),
                    ine: $("#etud_ine").val(),
                    nom: $("#etud_firstname").val(),
                    prenom: $("#etud_lastname").val(),
                    sexe: $("input[name=etud_sexe]:checked").val(),
                    dateNaiss: $("#etud_birthday").val(),
                    lieuNaiss: $("#etud_birthplace").val(),
                    email: $("#etud_email").val(),
                    tel: $("#etud_tel").val(),
                    nomTuteur: $("#res_name").val(),
                    contactTuteur: $("#res_tel").val(),
                    lienParente: $("#res_relationship").val(),
                    emailTuteur: $("#res_email").val(),
                    occupationTuteur: $("#res_occupation").val(),
                    adresseDomicile: $("#res_addr").val(),
                    idNation: $("#nationalite").val(),
                    cursus: get_lst_cursus()
                },
                success: function (data) {
                    result = isjson(data);
                    unwait();
                    if (result) {
                        if ($.trim(result.status) == "success") {
                            upload_picture(target);
                            $("#inscription_steps").attr("data-target", result.code);
                            $("#startUpload").trigger("click");
                            notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");
                            if ($("#rediirect_option").bootstrapSwitch("state")) {
                                ajaxview('<?php echo base_url(); ?>gestionetudiant/etudiant_maj')
                            } else {
                                ajaxview('<?php echo base_url(); ?>home/index')
                            }
                        } else {
                            notify("<?php echo $this->lang->line('jsfailend'); ?>", null, "warning");
                        }
                    } else {
                        notify("<?php echo $this->lang->line('jsserverencountererror'); ?>", null, "error");
                    }
                }
            });
        } catch (err) {
            alert(err);
            unwait();
        }
    }

</script>

