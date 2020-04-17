<script type="text/javascript" src="<?php echo base_url(); ?>assets/plugins/jquery-upload/jquery.upload-<?php echo $this->session->userdata('language'); ?>.js"></script>
<style>

    #inscription_tab_content .form-actions{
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
            <li><a href="javascript:" onclick=""><span class="fa fa-tasks"></span> <?php echo $this->lang->line('transaction'); ?></a> </li>
            <li class="active"><span class="fa fa-play"></span>  <?php echo $this->lang->line('inscription'); ?></li>
        </ul>

        <div class="vd_panel-menu hidden-sm hidden-xs" data-intro="<strong>Expand Control</strong><br/>To expand content page horizontally, vertically, or Both. If you just need one button just simply remove the other button code." data-step=5  data-position="left">
            <div data-action="remove-navbar" onclick="koriss_removeNavbar()" data-original-title="Remove Navigation Bar Toggle" data-toggle="tooltip" data-placement="bottom" class="remove-navbar-button menu"> <i class="fa fa-arrows-h"></i> </div>
            <div data-action="remove-header" onclick="koriss_removeHeader()" data-original-title="Remove Top Menu Toggle" data-toggle="tooltip" data-placement="bottom" class="remove-header-button menu"> <i class="fa fa-arrows-v"></i> </div>
            <div data-action="fullscreen" onclick="koriss_fullscreen()" data-original-title="Remove Navigation Bar and Top Menu Toggle" data-toggle="tooltip" data-placement="bottom" class="fullscreen-button menu"> <i class="glyphicon glyphicon-fullscreen"></i> </div>
        </div>
    </div>
</div><!-- header end -->

<div id="inscription_tab_content" class="vd_content-section clearfix"> <!-- Main content start -->
    <h1 class="page-title">
        <i class="fa fa-plus-square"></i> <?php echo $this->lang->line('inscritacad'); ?>
    </h1>
    <form id="form_inscription" data-current-step="0" class="form-horizontal">
        <div class="row">
            <div class="col-md-12">
                <div id="inscription_steps" data-target="00" class="panel widget light-widget panel-bd-top">
                    <div class="panel-heading bordered">
                        <h3 class="panel-title"> <span class="menu-icon"> <i class="fa fa-magic"></i> </span><?php echo $this->lang->line('insprocess'); ?></h3>
                        <div class="vd_panel-menu">
                            <div  class="menu entypo-icon"  onclick="ajaxview('<?php echo base_url(); ?>gestionetudiant/inscription')" > <i class="fa fa-refresh"></i> </div>
                            <div class="menu entypo-icon forbiden"> <i class="fa fa-minus"></i> </div>
                            <div class="menu entypo-icon"> <i class="fa fa-times"></i> </div>
                        </div>
                    </div>
                    <div class="panel-body-list">

                        <div class="form-wizard condensed" id="wizard-3">
                            <ul class="nav nav-pills nav-justified">
                                <li id="step_header_0" class="active"><a href="javascript:" onclick="move_step_to(0)">
                                        <div class="menu-icon"> 0 </div>
                                        <?php echo $this->lang->line('option'); ?> </a></li>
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
                                <li id="step_header_5" class=""><a  href="javascript:" >
                                        <div class="menu-icon"> 5 </div>
                                        <?php echo $this->lang->line('inscription'); ?> </a></li>
                                <li id="step_header_6" class=""><a href="javascript:">
                                        <div class="menu-icon"> 6 </div>
                                        <?php echo $this->lang->line('confirm'); ?> </a></li>
                            </ul>
                            <div class="tab-content no-bd pd-10">
                                <div id="inscription_step_0" style="min-height:340px;"  class="tab-pane active">

                                    <div id="option_panel" style="margin: 0px; padding-top: 5px; border: 2px solid red;"  data-current-step=1""  class="panel widget no-bd">

                                        <div style="margin: 0px; padding-bottom: 0px; padding-top: 5px; " class="panel-body">
                                            <div role="form" action="#" class="form-horizontal">
                                                <div class="form-wizard" id="wizard-5">
                                                    <div class="row mgbt-xs-0">
                                                        <div class="col-sm-3">
                                                            <ul class="nav nav-tabs nav-stacked">
                                                                <li class="active"><a data-toggle="tab" href="#option_step1">
                                                                        <div class="menu-icon"> 1 </div>
                                                                        <?php echo $this->lang->line('keyin'); ?> </a>
                                                                </li>
                                                                <li class=""><a data-toggle="tab" href="#option_step2">
                                                                        <div class="menu-icon"> 2 </div>
                                                                        <?php echo $this->lang->line('imptexcel'); ?> </a>
                                                                </li>

                                                            </ul>
                                                        </div>
                                                        <div class="col-sm-9">
                                                            <div style="padding-bottom:0; margin: 0;"  class="tab-content no-bd">

                                                                <div id="option_step1" class="tab-pane active">
                                                                    <div style="margin-top: -30px; height: 310px;" class="panel widget panel-bd-left light-widget">
                                                                        <div class="panel-body">
                                                                            <h2 style="margin-top: -20px; margin-bottom: 15px;" class="font-semi-bold"><strong><?php echo $this->lang->line('createonpupil'); ?></strong></h2>
                                                                            <h2 style="text-align:justify; line-height: 1.4;" class="font-light"><?php echo $this->lang->line('option_purpose_createonpupil') . " " . $this->lang->line('clicknexttocontinue'); ?></h2>                      
                                                                        </div>
                                                                    </div>
                                                                </div>

                                                                <div id="option_step2" class="tab-pane">
                                                                    <div style="margin-top: -30px; height: 310px;" class="panel widget panel-bd-left light-widget">
                                                                        <div class="panel-body">
                                                                            <a href="<?php echo base_url() ?>gestionetudiant/etudiant_import_download_template" class="btn btn-primary"><i class="fa fa-download"></i><?php echo $this->lang->line('downloadtemplate'); ?></a>
                                                                            <br/><br/>
                                                                            <button onclick="trigger_import(this)" class="btn btn-success" type="button"><i class="fa fa-upload"></i><?php echo $this->lang->line('importdata'); ?></button>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div id="inscription_step_1" style="min-height:340px;" class="tab-pane">
                                    <div class="row">
                                        <div class="col-xs-12 col-sm-6 col-md-8">
                                            <div class="form-group">
                                                <label class="col-sm-4 control-label"><?php echo $this->lang->line('matricule'); ?></label>
                                                <div class="col-sm-2 controls">
                                                    <input value="<?php echo $prefixe ?>" id="prefixe_matricule" name="prefixe" placeholder="<?php echo $this->lang->line('prefixe'); ?>"class="" type="text">
                                                </div>
                                                <div class="col-sm-4 controls">
                                                    <input id="num_auto_gene" name="num_auto_gene" placeholder="<?php echo $this->lang->line('autogensivide'); ?>"class="validate[funcCall[validate_matricule]]" type="text">
                                                </div>
                                                <div class="col-sm-2 controls">
                                                    <input value="<?php echo $sufixe ?>" id="sufixe_matricule" name="sufixe_matricule" placeholder="<?php echo $this->lang->line('sufixe'); ?>" type="text">
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="col-sm-4 control-label"><?php echo $this->lang->line('firstname'); ?></label>
                                                <div class="col-sm-8 controls">
                                                    <input id="etudiant_firstname" class="validate[required, maxSize[32]]" name="etudiant_firstname" type="text">
                                                </div>
                                            </div>

                                            <div class="form-group">
                                                <label class="col-sm-4 control-label"><?php echo $this->lang->line('lastname'); ?></label>
                                                <div class="col-sm-8 controls">
                                                    <input id="etudiant_lastname" name="etudiant_lastname" type="text" class="validate[maxSize[64]]">
                                                </div>
                                            </div>

                                            <div class="form-group">
                                                <label class="col-sm-4 control-label"><?php echo $this->lang->line('birthday'); ?></label>
                                                <div class="col-sm-8 controls">
                                                    <div class="input-group input-border"> 
                                                        <span class="input-group-addon no-bd no-bg"><i class="fa fa-calendar"></i></span>
                                                        <input id="etudiant_birthday" name="etudiant_birthday" class="datepicker no-bd validate[required]]" type="text" placeholder="dd/mm/yyyy">

                                                    </div>
                                                </div>
                                            </div>

                                            <div class="form-group">
                                                <label class="col-sm-4 control-label"><?php echo $this->lang->line('birthplace'); ?></label>
                                                <div class="col-sm-8 controls">
                                                    <input id="etudiant_birthplace" name="etudiant_birthplace" type="text" class="validate[maxSize[32]]">
                                                </div>
                                            </div>

                                            <div class="form-group">
                                                <label class="col-sm-4 control-label"><?php echo $this->lang->line('nationalite'); ?></label>
                                                <div class="col-sm-8 controls">
                                                    <select id="nationalite" class="width-90" placeholder="<?php echo $this->lang->line('nationalite'); ?>">
                                                        <option></option>
                                                        <?php $nationalite->getSelectOption("description"); ?>
                                                    </select>
                                                    <div style="width:8% !important;" class="btn-group">
                                                        <button type="button" class="btn btn-primary dropdown-toggle btn-sm" data-toggle="dropdown">
                                                            <span class="caret"></span>
                                                        </button>
                                                        <ul class="dropdown-menu" role="menu">
                                                            <li><a  onclick="nation_addnewrecord()" href="javascript:"><i class="fa fa-plus"></i> <?php echo $this->lang->line('new'); ?></a></li>

                                                            <li><a onclick="refresh_nationalite_list()" href="javascript:"><i class="fa fa-refresh"></i> <?php echo $this->lang->line('refresh'); ?></a></li>
                                                        </ul>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="form-group">
                                                <label class="col-sm-4 control-label"><?php echo $this->lang->line('tel'); ?></label>
                                                <div class="col-sm-8 controls">
                                                    <input id="etudiant_tel" name="etudiant_tel" type="text" class="validate[maxSize[32]]">
                                                </div>
                                            </div>

                                            <div class="form-group">
                                                <label class="col-sm-4 control-label"><?php echo $this->lang->line('email'); ?></label>
                                                <div class="col-sm-8 controls">
                                                    <input id="etudiant_email" name="etudiant_email" type="text" placeholder="example@gmail.com" class="validate[maxSize[64], custom[email]]">
                                                </div>
                                            </div>

                                        </div>
                                        <div class="col-xs-6 col-md-4">
                                            <div style="padding-left: 15px;" class="form-group">
                                                <a href="javascript:" onclick="etudiant_imgresizer()" >
                                                    <div id="user_imgpreviewcontenair" data-imgFolder = "" style="width: 184px; height: 184px; margin: 0; overflow: hidden;" class="thumbnail">
                                                        <img id="etudiant_img" width="180px" height="180px"  alt="Image !!!" src="" />
                                                    </div>
                                                </a>
                                                <a onclick="etudiant_imgresizer(this)" data-current-mode="select" style="width:185px; margin-top: 5px;" class="btn btn-primary btn-sm"><i class="fa fa-folder"></i>  <?php echo $this->lang->line('selectpic'); ?></a><br/>
                                                <a style="width:185px; margin-top: 5px;" onclick="deletePicture()" style="width: 184px;" class="btn btn-warning btn-sm" href="javascript:"> <span class="glyphicon glyphicon-remove"></span>  <?php echo $this->lang->line('deletepic'); ?></a>
                                            </div>
                                            <div style="padding-left: 15px;" class="vd_radio radio-success">
                                                <div class="form-group">
                                                    <input type="radio" checked value="m" id="etudiant_sexe_m" name="etudiant_sexe">
                                                    <label for="etudiant_sexe_m"> <?php echo $this->lang->line('m'); ?></label>

                                                    <input type="radio"  value="f" id="etudiant_sexe_f" name="etudiant_sexe">
                                                    <label for="etudiant_sexe_f"> <?php echo $this->lang->line('f'); ?> </label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div id="inscription_step_2" style="min-height:340px;" class="tab-pane">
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
                                <div id="inscription_step_3" class="tab-pane">

                                    <div class="thumbnail" style="overflow-y: auto; overflow-x: hidden; margin-bottom: 0px; width: 100%; height: 350px; padding: 10px 20px 20px; margin-top: -10px; ">
                                        <div class="label-wrapper">
                                            <label class="control-label"><?php echo $this->lang->line('documenttype'); ?> <span class="vd_red">*</span></label>
                                        </div>
                                        <div class="form-inline">
                                            <select class="width-60" id="documenttype">
                                                <?php $documenttype->getSelectOption("description"); ?>
                                            </select>
                                            <div style="width:8% !important;" class="btn-group">
                                                <button type="button" class="btn btn-primary dropdown-toggle btn-sm" data-toggle="dropdown">
                                                    <span class="caret"></span>
                                                </button>
                                                <ul class="dropdown-menu" role="menu">
                                                    <li><a  onclick="type_doc_addnewrecord()" href="javascript:"><i class="fa fa-plus"></i> <?php echo $this->lang->line('new'); ?></a></li>

                                                    <li><a onclick="refresh_type_doc_list()" href="javascript:"><i class="fa fa-refresh"></i> <?php echo $this->lang->line('refresh'); ?></a></li>
                                                </ul>
                                            </div>
                                            <div title="<?php echo $this->lang->line('selectfile'); ?>" id="advancedUpload" data-preview="no" class="btn-sm" style="margin-bottom:20px"><i class=" fa fa-file"> <?php echo $this->lang->line('selectfile'); ?></i></div>
                                        </div>  

                                        <div style="display: none;" class="ajax-file-upload-green" id="startUpload">Save (Enregistrer)</div>

                                    </div>
                                </div>
                                 <div id="inscription_step_4" class="tab-pane">
                                    <div class="panel panel-default">
                                        <div class="panel-heading"><strong><?php echo $this->lang->line('cursusacad'); ?>:</strong> <?php echo $this->lang->line('repecteordrchono'); ?> </div>
                                        <table id="tbl_cursus_academique" class="table table-bordered table-hover">
                                            <thead>
                                                <tr>
                                                    <th><?php echo $this->lang->line('anneeacademique'); ?></th><th style="width:25%"><?php echo $this->lang->line('nivann'); ?></th><th style="width:35%"><?php echo $this->lang->line('filièreformation'); ?></th><th style="width:15%"><?php echo $this->lang->line('resultat'); ?></th>
                                                    <th><button title="Inserer ligne" onclick="fct_inserer_cursus_row()" type="button" class="btn btn-sm btn-primary"><i class="fa fa-plus-square"></i></button></th>
                                                </tr>
                                            </thead>
                                        </table>
                                    </div>
                                </div>
                                <div id="inscription_step_5" style="min-height:340px;" class="tab-pane">
                                    <div style="margin:0;" class="row">
                                        <div class="col-md-6">
                                            <div style="margin-bottom:0;" class="panel widget light-widget panel-bd-left">
                                                <div style="padding:5px 15px;" class="panel-body">
                                                    <div class="form-group">
                                                        <label class="col-sm-4 control-label"><?php echo $this->lang->line('filiere'); ?></label>
                                                        <div class="col-sm-8 controls">
                                                            <select id="inscription_filiere" class="width-100 validate[required]">
                                                                <option></option>
                                                                <?php $rsfiliere->getSelectOption("description"); ?>
                                                            </select>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div style="margin-bottom:0;" class="panel widget light-widget panel-bd-left">
                                                <div style="padding:5px 15px;" class="panel-body">
                                                    <div class="form-group">
                                                        <label class="col-sm-4 control-label"><?php echo $this->lang->line('niveau'); ?></label>
                                                        <div class="col-sm-8 controls">
                                                            <select id="inscription_niveau" class="width-100 validate[required]">
                                                                <option></option>
                                                                <?php $rsniveau->getSelectOption("description"); ?>
                                                            </select>
                                                        </div>
                                                    </div>

                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div style="margin-top:10px;" class="panel widget panel-bd-top light-widget">
                                                <div class="panel-body">
                                                    <h2 style="line-height:1.5;" class="font-light aj"> <?php echo $this->lang->line('ins_peda_msg') ?></h2>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div id="inscription_step_6" style="min-height:340px;"  class="tab-pane">
                                    <div class="panel widget panel-bd-left light-widget">
                                        <div class="panel-body">
                                            <h2 class="font-light aj"> <?php echo $this->lang->line('conf_msg_saving') . " <span class='vd_googleplus'>" . $scholaryear . '</span>'; ?></h2>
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
                                        <div class="col-xs-6"> <a href="javascript:" id="btn_incript_step_prevews" onclick="move_step_to($('#form_inscription').attr('data-current-step') - 1)" class="btn vd_btn prev"><span class="menu-icon"><i class="fa fa-fw fa-chevron-circle-left"></i></span><?php echo $this->lang->line('previous'); ?></a> </div>
                                        <div class="col-xs-6 text-right"> <a href="javascript:" id="btn_incript_step_next" onclick="move_step_to($('#form_inscription').attr('data-current-step') * 1 + 1)" class="btn vd_btn next"><?php echo $this->lang->line('next'); ?> <span class="menu-icon"><i class="fa fa-fw fa-chevron-circle-right"></i></span></a></div>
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
<form id="frm_import_data"  name="frm_import_data">
    <input style="display:none;" onchange="conf_import_data_etudiant(this)" type="file" accept=".xls"  name="import_data_etudiant" id="import_data_etudiant"/>
</form>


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
        $("#form_inscription").validationEngine("attach", {scroll: false});
        if (!skipreadyfunction) {
            $("#rediirect_option").bootstrapSwitch();

            $("select").select2({allowClear: true});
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

    function deletePicture() {
        ajax_img_data = null;
        $("#user_imgpreviewcontenair img").attr("src", "")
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

    function move_step_to(rowIndex) {

        var curr = $("#form_inscription").attr("data-current-step");

        if (!$("#form_inscription").validationEngine("validate")) {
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
            conf_save_inscription();
            return 0;
        }


        $("#inscription_step_" + curr).removeClass("active");
        $("#step_header_" + curr).removeClass("active");

        $("#inscription_step_" + rowIndex).addClass("active");
        $("#step_header_" + rowIndex).addClass("active");

        $("#form_inscription").attr("data-current-step", rowIndex);

    }

    function conf_save_inscription() {
        // if($("#form_inscription").validationEngine("validate")){
        confirmbox("ajax_save_inscription()");
        //  }
    }

    function update_db_picture(code, img_name) {
        wait();
        $.ajax({
            url: "<?php echo base_url(); ?>gestionetudiant/update_etudiant_img_name",
            type: "post",
            async: false,
            data: {
                target: code,
                value: img_name
            },
            success: function (data) {
                unwait();
                result = isjson(data);
                if (result) {

                }
            }
        });
    }

    function upload_picture(code) {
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
                    notify("<?php echo $this->lang->line('jsfailend'); ?>", null, "warning");
                }
            } catch (err) {
                notify("<?php echo $this->lang->line('jsserverencountererror'); ?>" + err, null, "warning");
            }
        }
    }

    function ajax_save_inscription() {
        try {
            wait();
            $.ajax({
                type: "POST",
                async: false,
                url: "<?php echo base_url(); ?>gestionetudiant/inscription_save",
                data: {
                    prefixe_matricule: $("#prefixe_matricule").val(),
                    sufixe_matricule: $("#sufixe_matricule").val(),
                    num_auto_gene: $("#num_auto_gene").val(),
                    nom: $("#etudiant_firstname").val(),
                    prenom: $("#etudiant_lastname").val(),
                    sexe: $("input[name=etudiant_sexe]:checked").val(),
                    dateNaiss: $("#etudiant_birthday").val(),
                    lieuNaiss: $("#etudiant_birthplace").val(),
                    email: $("#etudiant_email").val(),
                    tel: $("#etudiant_tel").val(),
                    nomTuteur: $("#res_name").val(),
                    contactTuteur: $("#res_tel").val(),
                    lienParente: $("#res_relationship").val(),
                    emailTuteur: $("#res_email").val(),
                    occupationTuteur: $("#res_occupation").val(),
                    adresseDomicile: $("#res_addr").val(),
                    idNation: $("#nationalite").val(),
                    tagetyear: "<?php echo $idyear; ?>",
                    filiere: $("#inscription_filiere").val(),
                    niveau: $("#inscription_niveau").val(),
                    cursus: get_lst_cursus()
                },
                success: function (data) {
                    unwait();
                    result = isjson(data);
                    if (result) {
                        if ($.trim(result.status) == "success") {
                            $("#inscription_steps").attr("data-target", result.code);
                            upload_picture(result.code);
                            $("#startUpload").trigger("click");
                            notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");
                            if ($("#rediirect_option").bootstrapSwitch("state")) {
                                ajaxview('<?php echo base_url(); ?>gestionetudiant/inscription')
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
        }
    }

    function nation_addnewrecord() {
        ajaxpopupform("<?php echo base_url(); ?>gestionetudiant/nationalitenew", false, false, "me");
    }

    function refresh_nationalite_list() {
        $.ajax({
            type: "POST",
            url: "<?php echo base_url() ?>gestionetudiant/refresh_nationalite_list",
            success: function (data) {
                result = isjson(data);
                if (result) {
                    var n = result.records.length;
                    var i = 0;
                    var opt = '<option value=""><?php echo $this->lang->line("none"); ?></option>';
                    for (i = 0; i < n; i++) {
                        opt = opt + '<option value="' + result.records[i].id + '">' + result.records[i].description + '</option>';
                    }
                    $('#nationalite').empty();
                    $('#nationalite').append(opt);
                }
            }
        });
    }

    function type_doc_addnewrecord() {
        ajaxpopupform("<?php echo base_url(); ?>gestionetudiant/documentnew", false, false, "me");
    }

    function refresh_type_doc_list() {
        $.ajax({
            type: "POST",
            url: "<?php echo base_url() ?>gestionetudiant/refresh_type_document_list",
            success: function (data) {
                result = isjson(data);
                if (result) {
                    var n = result.records.length;
                    var i = 0;
                    var opt = '<option value=""><?php echo $this->lang->line("none"); ?></option>';
                    for (i = 0; i < n; i++) {
                        opt = opt + '<option  value="' + result.records[i].id + '">' + result.records[i].description + '</option>';
                    }
                    $('#documenttype').empty();
                    $('#documenttype').append(opt);
                }
            }
        });
    }

    function trigger_import(me) {
        $("#import_data_etudiant").trigger("click");
    }

    function conf_import_data_etudiant() {
        confirmbox("import_data_etudiant()");
    }

    function import_data_etudiant() {
        var avatarForm = $("#frm_import_data"),
                myform = new FormData(avatarForm[0]);
        try {
            if (!!window.FormData) {
                wait();
                $.ajax({
                    url: "<?php echo base_url(); ?>gestionetudiant/etudiant_import_extract_data",
                    type: "post",
                    async: false,
                    data: myform,
                    processData: false,
                    contentType: false,
                    success: function (data) {
                        unwait();
                        result = isjson(data);
                        if (result && $.trim(result.status) == "success") {
                            $("#inscription_tab_content").fadeOut().empty().append(result.content).fadeIn();
                        } else {
                            notify("<?php echo $this->lang->line('jsfailend'); ?>", null, "error");
                        }
                    }
                });
            } else {
                notify("<?php echo $this->lang->line('jsfailend'); ?>", null, "error");
            }
        } catch (err) {
            unwait();
            notify("<?php echo $this->lang->line('jsserverencountererror'); ?>", null, "error");
        }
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
                matricule: $("#prefixe_matricule").val()+$("#num_auto_gene").val()+$("#sufixe_matricule").val()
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
    

</script>

