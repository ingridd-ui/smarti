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
                            <div  class="menu entypo-icon"  onclick="ajaxview('<?php echo base_url(); ?>gestionetudiant/inscription_new')" > <i class="fa fa-refresh"></i> </div>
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
                                        <?php echo $this->lang->line('classe'); ?> </a></li>
                                <li id="step_header_6" class=""><a  href="javascript:" >
                                        <div class="menu-icon"> 6 </div>
                                        <?php echo $this->lang->line('frais'); ?> </a></li>
                                <li id="step_header_7" class=""><a href="javascript:">
                                        <div class="menu-icon"> 7 </div>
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
                                        
                                        <div class="col-xs-12 col-md-8">
                                            <div class="form-group">
                                                <label class="col-sm-4 control-label"><?php echo $this->lang->line('matricule'); ?></label>
                                                <div class="col-sm-8 controls">
                                                    <div class="input-group">
                                                        <input disabled class="validate[funcCall[validate_matricule]]" value="" name="matricule" id="etud_matricule" type="text" placeholder="<?php echo $this->lang->line('matricule'); ?>">
                                                        <span class="input-group-addon"><input onchange="activate_matricule_etudiant(this)" type="checkbox" name="update_mat" value="1" /></span> 
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="col-sm-4 control-label"><?php echo $this->lang->line('ine'); ?></label>
                                                <div class="col-sm-8 controls">
                                                    <input class="validate[maxSize[32]]" value="" name="ine" id="etud_ine" type="text" maxlength="32" placeholder="<?php echo $this->lang->line('ine'); ?>">
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="col-sm-4 control-label"><?php echo $this->lang->line('firstname'); ?></label>
                                                <div class="col-sm-8 controls">
                                                    <input id="etudiant_firstname" class="validate[required, maxSize[32]]" name="nom" type="text">
                                                </div>
                                            </div>

                                            <div class="form-group">
                                                <label class="col-sm-4 control-label"><?php echo $this->lang->line('lastname'); ?></label>
                                                <div class="col-sm-8 controls">
                                                    <input id="etudiant_lastname" name="prenom" type="text" class="validate[maxSize[64]]">
                                                </div>
                                            </div>

                                            <div class="form-group">
                                                <label class="col-sm-4 control-label"><?php echo $this->lang->line('birthday'); ?></label>
                                                <div class="col-sm-8 controls">
                                                    <div class="input-group input-border"> 
                                                        <span class="input-group-addon no-bd no-bg"><i class="fa fa-calendar"></i></span>
                                                        <input id="etudiant_birthday" name="dateNaiss" class="datepicker no-bd validate[required]]" type="text" placeholder="dd/mm/yyyy">
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="form-group">
                                                <label class="col-sm-4 control-label"><?php echo $this->lang->line('birthplace'); ?></label>
                                                <div class="col-sm-8 controls">
                                                    <input id="etudiant_birthplace" name="lieuNaiss" type="text" class="validate[maxSize[32]]">
                                                </div>
                                            </div>
                                            
                                            <div class="form-group">
                                                <label class="col-sm-4 control-label"><?php echo $this->lang->line('paysnaiss'); ?></label>
                                                <div class="col-sm-8 controls">
                                                    <select id="idPaysnaiss" name="idPaysnaiss" class="width-90" placeholder="<?php echo $this->lang->line('paysnaiss'); ?>">
                                                        <option></option>
                                                        <?php $pays->getSelectOption("description", 1); ?>
                                                    </select>
                                                    <div style="width:8% !important;" class="btn-group">
                                                        <button type="button" class="btn btn-primary dropdown-toggle btn-sm" data-toggle="dropdown">
                                                            <span class="caret"></span>
                                                        </button>
                                                        <ul class="dropdown-menu" role="menu">
                                                            <li><a  onclick="pays_addnewrecord()" href="javascript:"><i class="fa fa-plus"></i> <?php echo $this->lang->line('new'); ?></a></li>

                                                            <li><a onclick="refresh_pays_list()" href="javascript:"><i class="fa fa-refresh"></i> <?php echo $this->lang->line('refresh'); ?></a></li>
                                                        </ul>
                                                    </div>
                                                </div>
                                            </div>
                                            
                                            <div class="form-group">
                                                <label class="col-sm-4 control-label"><?php echo $this->lang->line('nationalite'); ?></label>
                                                <div class="col-sm-8 controls">
                                                    <select id="nationalite" name="idNation" class="width-90" placeholder="<?php echo $this->lang->line('nationalite'); ?>">
                                                        <option></option>
                                                        <?php $nationalite->getSelectOption("description", 1); ?>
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
                                                <div class="col-sm-4 controls">
                                                    <input id="etudiant_tel" name="tel" value="226" type="text" class="validate[maxSize[32]]">
                                                </div>
                                                <div class="col-sm-4 controls">
                                                    <input id="etudiant_tel2" name="tel2" value="226" type="text" class="validate[maxSize[32]]">
                                                </div>
                                            </div>

                                            <div class="form-group">
                                                <label class="col-sm-4 control-label"><?php echo $this->lang->line('email'); ?></label>
                                                <div class="col-sm-8 controls">
                                                    <input id="etudiant_email" name="email" type="text" placeholder="example@gmail.com" class="validate[maxSize[64], custom[email]]">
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
                                                    <input type="radio" checked value="m" id="etudiant_sexe_m" name="sexe">
                                                    <label for="etudiant_sexe_m"> <?php echo $this->lang->line('m'); ?></label>

                                                    <input type="radio"  value="f" id="etudiant_sexe_f" name="sexe">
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
                                                    <input id="res_name" name="nomTuteur" type="text" class="validate[maxSize[64]]">
                                                </div>
                                            </div>

                                            <div class="form-group">
                                                <label class="col-sm-4 control-label"><?php echo $this->lang->line('occupation'); ?></label>
                                                <div class="col-sm-7 controls">
                                                    <input id="res_occupation" name="occupationTuteur" type="text" class="validate[maxSize[24]]">
                                                </div>
                                            </div>

                                            <div class="form-group">
                                                <label class="col-sm-4 control-label"><?php echo $this->lang->line('relationship'); ?></label>
                                                <div class="col-sm-7 controls">
                                                    <input id="res_relationship" name="lienParente" type="text" class="validate[maxSize[16]]">
                                                </div>
                                            </div>

                                            <div class="form-group">
                                                <label class="col-sm-4 control-label"><?php echo $this->lang->line('email'); ?></label>
                                                <div class="col-sm-7 controls">
                                                    <input id="res_email" name="emailTuteur" type="text" class="validate[maxSize[64], custom[email]]">
                                                </div>
                                            </div>

                                            <div class="form-group">
                                                <label class="col-sm-4 control-label"><?php echo $this->lang->line('tel'); ?></label>
                                                <div class="col-sm-7 controls">
                                                    <input id="res_tel" name="contactTuteur" type="text" class="validate[maxSize[32]]">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-xs-6 col-md-4">
                                            <div class="form-group">
                                                <textarea id="res_addr" name="adresseDomicile" class="width-90 validate[maxSize[128]]" style="height:250px;"  placeholder="<?php echo $this->lang->line('adressedom'); ?>"></textarea>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div id="inscription_step_3" style="min-height:340px;"  class="tab-pane">
                                    <div class="panel panel-default">
                                        <div class="panel-heading"><strong><?php echo $this->lang->line('cursusacad'); ?>:</strong> <?php echo $this->lang->line('repecteordrchono'); ?> </div>
                                        <table id="tbl_fj" class="table table-bordered table-hover">
                                            <thead>
                                                <tr>
                                                    <th><?php echo $this->lang->line('titre'); ?></th>
                                                    <th style="width:40%;"><?php echo $this->lang->line('fj'); ?></th>
                                                    <th style="width:80px;" class="ac">
                                                        <button title="Inserer une ligne" onclick="fct_inserer_fj_row()" type="button" class="btn btn-sm btn-primary"><i class="fa fa-plus-square"></i></button>
                                                    </th>
                                                </tr>
                                            </thead>
                                        </table>
                                    </div>
                                </div>
                                <div id="inscription_step_4" style="min-height:340px;"  class="tab-pane">
                                    <div class="panel panel-default">
                                        <div class="panel-heading"><strong><?php echo $this->lang->line('cursusacad'); ?>:</strong> <?php echo $this->lang->line('repecteordrchono'); ?> </div>
                                        <table id="tbl_cursus_academique" class="table table-bordered table-hover">
                                            <thead>
                                                <tr>
                                                    <th><?php echo $this->lang->line('pays'); ?></th>
                                                    <th><?php echo $this->lang->line('ville'); ?></th>
                                                    <th><?php echo $this->lang->line('institut'); ?></th>
                                                    <th style="width:10%;"><?php echo $this->lang->line('annee'); ?></th>
                                                    <th style="width:15%"><?php echo $this->lang->line('niveau'); ?></th>
                                                    <th style="width:17%"><?php echo $this->lang->line('filièreformation'); ?></th>
                                                    <th style="width:10%"><?php echo $this->lang->line('resultat'); ?></th>
                                                    <th style="width:30px;" class="ac">
                                                        <button title="Inserer ligne" onclick="fct_inserer_cursus_row()" type="button" class="btn btn-sm btn-primary"><i class="fa fa-plus-square"></i></button>
                                                    </th>
                                                </tr>
                                            </thead>
                                        </table>
                                    </div>
                                </div>
                                <div id="inscription_step_5" style="min-height:340px;" class="tab-pane">
                                    <div style="margin:0;" class="row">
                                        <div class="col-md-8">
                                            <div class="form-group">
                                                <label class="col-sm-4 control-label"><?php echo $this->lang->line('dateInscription'); ?></label>
                                                <div class="col-sm-8 controls">
                                                    <div class="input-group input-border"> 
                                                        <span class="input-group-addon no-bd no-bg"><i class="fa fa-calendar"></i></span>
                                                        <input id="dateInscription" value="<?php echo date('d/m/Y') ?>" name="dateInscrit" class="datepicker no-bd validate[required]]" type="text" placeholder="dd/mm/yyyy">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="col-md-4 control-label"><?php echo $this->lang->line('anneescholaire'); ?></label>
                                                <div class="col-md-8 controls">
                                                    <select onchange="set_current_year()" id="inscription_annee" name="annee" class="width-100 validate[required]">
                                                        <option></option>
                                                        <?php $rsAnnee->getSelectOption("description", ['status',1]); ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="col-md-4 control-label"><?php echo $this->lang->line('filiere'); ?></label>
                                                <div class="col-md-8 controls">
                                                    <select onchange="get_lst_specialite()" id="inscription_filiere" name="filiere" class="width-100 validate[required]">
                                                        <option></option>
                                                        <?php $rsfiliere->getSelectOption("description"); ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="col-md-4 control-label"><?php echo $this->lang->line('niveau'); ?></label>
                                                <div class="col-md-8 controls">
                                                    <select onchange="filter_periode_by_niveau()" id="inscription_niveau" name="niveau" class="width-100 validate[required]">
                                                        <option></option>
                                                        <?php $rsniveau->getSelectOption("description"); ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div id="row_specialite" class="form-group hide">
                                                <label class="col-md-4 control-label"><?php echo $this->lang->line('specialite'); ?></label>
                                                <div class="col-md-8 controls">
                                                    <select id="lst_specialite" name="specialite" placeholder="<?php echo $this->lang->line("specialite"); ?>" class="validate[required] width-100">
                                                        <option></option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="col-md-4 control-label"><?php echo $this->lang->line('typeins'); ?></label>
                                                <div class="col-md-8 controls">
                                                    <select id="inscription_type" name="type" class="width-100 validate[required]">
                                                        <option></option>
                                                        <?php $rstype->getSelectOption("libelle"); ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="col-md-4 control-label"><?php echo $this->lang->line('hasbourse'); ?></label>
                                                <div class="col-md-2 controls">
                                                    <div class="vd_radio radio-success">
                                                        <input onchange="activate_bourse(this)" type="radio" name="hasBourse" id="hasBourse_yes" value="1">
                                                        <label for="hasBourse_yes"> <?php echo $this->lang->line('yes'); ?> </label>
                                                        <input onchange="activate_bourse(this)" checked type="radio" name="hasBourse" id="hasBourse_no" value="0">
                                                        <label for="hasBourse_no"> <?php echo $this->lang->line('no'); ?> </label>
                                                    </div>
                                                </div>
                                                <div class="col-md-6 controls">
                                                    <select disabled id="lst_bourse" name="idBourse" class="width-100 fr validate[required]" placeholder="<?php echo $this->lang->line('bourse'); ?>">
                                                        <option></option>
                                                        <?php $rsBourse->getSelectOption("bourse"); ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="col-md-4 control-label"><?php echo $this->lang->line('insdefinitif'); ?></label>
                                                <div class="col-md-8 controls">
                                                    <div class="vd_radio radio-success">
                                                        <input type="radio" name="isConfirmed" id="isConfirmed_yes" value="1" checked="">
                                                        <label for="isConfirmed_yes"> <?php echo $this->lang->line('yes'); ?> </label>
                                                        <input type="radio" name="isConfirmed" id="isConfirmed_no" value="0">
                                                        <label for="isConfirmed_no"> <?php echo $this->lang->line('no'); ?> </label>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-4">

                                        </div>
                                    </div>
                                </div>
                                <div id="inscription_step_6" style="min-height:340px;"  class="tab-pane">
                                    <table id="dt_frais_liste" class="table table-bordered table-hover frais_charge">
                                        <thead>
                                            <tr>
                                                <th><a href="javascript:;" onclick="load__frais_classe_force()"><i class="fa fa-refresh"></i> <?php echo $this->lang->line('charge'); ?></a></th>
                                                <th style="width:30%;" class="ar"><?php echo $this->lang->line('montant'); ?></th>
                                                <th style="width:20px;"  class="ac"><?php echo $this->lang->line('action'); ?></th>
                                            </tr>
                                            <tr class="">
                                                <td class="">
                                                    <select id="type_charge_etudiant" <?php echo $disabled ?> class="width-100" placeholder="<?php echo $this->lang->line('type_charge'); ?>">
                                                        <option></option>
                                                        <?php $rstypecharge->getSelectOption("libelle"); ?>
                                                    </select>
                                                </td>
                                                <td><input <?php echo $disabled ?> id="montant_type_charge" class="ar" type="text" /></td>
                                                <td class="ac">
                                                    <button <?php echo $disabled ?> type="button" onclick="frais_insert_row()" class="btn btn-primary btn-sm"><i class="fa fa-check"></i></button>
                                                </td>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            
                                        </tbody>
                                    </table>
                                    <div class="panel widget light-widget panel-bd-top frais_charge">
                                        <div class="panel-body" style="margin:0; padding: 10px 0 0 0;">
                                            <div style="margin:0; padding: 0;" class="row">
                                                <div class="col-md-6 col-md-offset-6 no-padding">
                                                    <table id="cmd_table_amt" style="margin:0;" class="table-condensed table">
                                                        <tbody>
                                                            <tr id="cmd_montant_amt_row">
                                                                <td style="vertical-align:middle;"><?php echo $this->lang->line('mntotal'); ?></td>
                                                                <td>
                                                                    <input type="text" class="width-100 ar disabled" placeholder="0.00" readonly="" name="frais_total" id="frais_total">
                                                                </td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="frais_charge_bourse hide">
                                        <div class="alert alert-warning"> <span class="vd_alert-icon"><i class="fa fa-exclamation-triangle vd_yellow"></i></span><strong>Bourse activée!</strong> <?php echo $this->lang->line('priseenchbour'); ?></div>
                                    </div>
                                </div>
                                <div id="inscription_step_7" style="min-height:340px;"  class="tab-pane">
                                    <div class="panel widget panel-bd-left light-widget">
                                        <div class="panel-body">
                                            <h2 class="font-light aj"> <?php echo $this->lang->line('conf_msg_saving') . " <span id='currentyearlib' class='vd_googleplus'></span>"; ?></h2>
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
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Panel Widget --> 
            </div>
            <!-- col-md-12 --> 
        </div>
    </form>   
    <div class="panel-footer ar">
        <button type="button" onclick="ajaxview('<?php echo base_url(); ?>gestionetudiant/inscription')" class="btn btn-default fl"><?php echo $this->lang->line('backtolist'); ?></button>
        <a href="javascript:" id="btn_incript_step_prevews" onclick="move_step_to($('#form_inscription').attr('data-current-step') - 1)" class="btn btn-warning prev"><span class="menu-icon"><i class="fa fa-fw fa-chevron-circle-left"></i></span><?php echo $this->lang->line('previous'); ?></a>
        <a href="javascript:" id="btn_incript_step_next" onclick="move_step_to($('#form_inscription').attr('data-current-step') * 1 + 1)" class="btn btn-primary next"><?php echo $this->lang->line('next'); ?> <span class="menu-icon"><i class="fa fa-fw fa-chevron-circle-right"></i></span></a>
    </div>
</div> <!-- Main content end -->
<form id="frm_import_data"  name="frm_import_data">
    <input style="display:none;" onchange="conf_import_data_etudiant(this)" type="file" accept=".xls"  name="import_data_etudiant" id="import_data_etudiant"/>
</form>


<script type="text/javascript">
    $(document).ready(function () {
        $("#form_inscription").validationEngine("attach", {scroll: false});
        if (!skipreadyfunction) {
            $("#rediirect_option").bootstrapSwitch();

            $("#form_inscription select").select2({allowClear: true});
            clear_select2error();

            $(".datepicker").datepicker({
                language: '<?php echo $this->session->userdata('language'); ?>',
                format: 'dd/mm/yyyy',
                autoclose: true
            });
        }
    });

    skipreadyfunction = true;
    
    function activate_bourse(){
        if ($('#hasBourse_yes').is(':checked')) {
            $('#lst_bourse').prop('disabled', false);
            $('.frais_charge').addClass('hide');
            $('.frais_charge_bourse').removeClass('hide');
        } else {
            $('#lst_bourse').select2('val','').prop('disabled', true);
            $('.frais_charge').removeClass('hide');
            $('.frais_charge_bourse').addClass('hide');
        }
        clear_select2error();
    }
    
    function set_current_year(){
        $('#currentyearlib').text($("#inscription_annee option:selected").text());
    }

    function prepare_img_upload() {

        var data = $("#_avatar_form").find('.avatar-data').clone(),
                fj = $("#_avatar_form").find('.avatar-input').clone(),
                current_previewer = $("#default_avatar img").clone();
        $("#user_imgpreviewcontenair").empty().append(current_previewer);
        $("#form_inscription").append(fj);
        $("#form_inscription").append(data);
        closepopupform();
    }

    function deletePicture() {
        $("#form_inscription").find('.avatar-data').remove();
        $("#form_inscription").find('.avatar-input').remove();
        $("#user_imgpreviewcontenair").empty();
    }

    function frais_insert_row() {
        var tr = 'tr_' + $("#type_charge_etudiant").val();
        if ($("#" + tr).length) {
            notify("<?php echo $this->lang->line('validate_dupplicate'); ?>", null, "warning");
            return 0;
        }
        $('#dt_frais_liste tbody').append(
                '<tr id="' + tr + '"><td><input name="charge[]" type="hidden" value="' + $("#type_charge_etudiant").val() + '" />' + $("#type_charge_etudiant option:selected").text() + '</td>' +
                '<td><input name="montant[]" type="hidden" class="montant" value="' + accounting.unformat($("#montant_type_charge").val()) + '" /><div class="ar width-100">' + accounting.formatNumber($("#montant_type_charge").val()) + '</div></td>' +
                '<td><div class="ac width-100"><button onclick="tbl_remove_row(this)" type="button" class="btn btn-warning btn-xs"><i class="fa fa-times"></i></button></div></td></tr>'
                );
        calculate_total_frais();
    }

    function load__frais_classe() {
        if ($('#frais_total').attr('is-loaded') == 'true') {
            return 1;
        }
        load__frais_classe_force();
    }

    function load__frais_classe_force() {
        $('#dt_frais_liste .montant').each(function () {
            tbl_remove_row(this);
        });
        $('#frais_total').val('');
        wait();
        try {
            $.ajax({
                type: "POST",
                url: "<?php echo base_url() ?>generalite/config_frais_scolaire_load",
                data: {
                    filiere: $('#inscription_filiere').val(),
                    niveau: $('#inscription_niveau').val(),
                    type: $('#inscription_type').val()
                },
                success: function (data) {
                    unwait();
                    result = isjson(data);
                    $('#frais_total').val(accounting.formatNumber(result.montant)).attr('is-loaded', 'true');
                    if (result && $.trim(result.status) == "success") {
                        var n = result.charge.length, i = 0;
                        for (i = 0; i < n; i++) {
                            $('#dt_frais_liste tbody').append(
                                    '<tr id="tr_' + result.charge[i].idCharge + '"><td><input name="charge[]" type="hidden" value="' + result.charge[i].idCharge + '" />' + result.charge[i].libelle + '</td>' +
                                    '<td><input name="montant[]" type="hidden" class="montant" value="' + result.charge[i].montant + '" /><div class="ar width-100">' + accounting.formatNumber(result.charge[i].montant) + '</div></td>' +
                                    '<td class=""><div class="ac width-100"><button onclick="tbl_remove_row(this)" type="button" <?php echo $disabled ?> class="btn btn-warning btn-xs"><i class="fa fa-times"></i></button></div></td><tr>'
                                    );
                        }
                    }
                }
            });
        } catch (err) {
            unwait();
        }
    }

    function calculate_total_frais() {
        var total = 0;
        $('#dt_frais_liste .montant').each(function () {
            total += accounting.unformat($(this).val());
        });
        $('#frais_total').val(accounting.formatNumber(total));
    }

    function get_lst_specialite() {
        $('#row_specialite').addClass('hide');
        $('#lst_specialite').select2('val', '').empty();
        if (!$('#inscription_filiere').val() > 0 || !$('#inscription_niveau').val() > 0) {
            return 0;
        }
        wait();
        try {
            $.ajax({
                type: "POST",
                data: {
                    filiere: $('#inscription_filiere').val(),
                    niveau: $('#inscription_niveau').val(),
                },
                url: "<?php echo base_url() ?>generalite/get_lst_specialite",
                success: function (data) {
                    unwait();
                    result = isjson(data);
                    var n = result.records.length;
                    var i = 0;
                    if (n > 0) {
                        $('#row_specialite').removeClass('hide');
                        var opt = '<option value=""></option>';
                        for (i = 0; i < n; i++) {
                            opt = opt + '<option  value="' + result.records[i].id + '">' + result.records[i].libelle + '</option>';
                        }
                        $('#lst_specialite').append(opt);
                    }
                }
            });
        } catch (err) {
        }
    }

    function filter_periode_by_niveau() {
        var niv = $('#matiere_niveau').val();
        $('#matiere_periode option').each(function () {
            if (niv == $(this).attr('data-idNiveau')) {
                $(this).removeClass('hide');
            } else {
                $(this).addClass('hide');
            }
        });
        get_lst_specialite();
    }

    function fct_inserer_fj_row() {
        $('#tbl_fj').append(
                '<tr>' +
                '<td><input type="text" name="fj_titre[]" class="validate[required]" /></td>' +
                '<td><input type="file" name="tj_file[]" class="validate[required]" /></td>' +
                '<td class="ac"><button type="button" onclick="tbl_remove_row(this)" class="btn btn-sm btn-warning"><i class="fa fa-times"></i></button></td>' +
                '</tr>');
    }

    function fct_inserer_cursus_row() {
        $('#tbl_cursus_academique').append(
                '<tr>' +
                '<td><input type="text" name="cursus_pays[]" class="cursus_institut validate[required]" /></td>' +
                '<td><input type="text" name="cursus_ville[]" class="cursus_institut validate[required]" /></td>' +
                '<td><input type="text" name="cursus_institut[]" class="cursus_institut validate[required]" /></td>' +
                '<td><input type="text" name="cursus_annee[]" class="cursus_annee validate[required]" /></td>' +
                '<td><input type="text" name="cursus_niveau[]" class="cursus_niveau validate[required]" /></td>' +
                '<td><input type="text" name="cursus_filiere[]" class="cursus_filiere validate[required]" /></td>' +
                '<td><input type="text" name="cursus_resultat[]" class="cursus_resultat validate[required]" /></td>' +
                '<td><button type="button" onclick="tbl_remove_row(this)" class="btn btn-sm btn-warning"><i class="fa fa-times"></i></button></td>' +
                '</tr>');
    }

    function tbl_remove_row(me) {
        $(me).parents('tr').remove();
        calculate_total_frais();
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

        if (rowIndex * 1 > 5) {
            load__frais_classe();
        }

        if (rowIndex * 1 >= 7) {
            $("#btn_incript_step_next").html("<i class='fa fa-save'></i> <?php echo $this->lang->line('save'); ?> ");
            $("#btn_incript_step_next").attr("class", "btn btn-success");
        } else {
            $("#btn_incript_step_next").html("<?php echo $this->lang->line('next'); ?><i class='fa fa-fw fa-chevron-circle-right'></i>");
            $("#btn_incript_step_next").attr("class", "btn btn-primary next");
        }

        if (rowIndex > 7) {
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
        confirmbox("save_inscription()");
    }

    function save_inscription() {
        var myform = $("#form_inscription");
        wait();
        try {
            $.ajax({
                url: "<?php echo base_url(); ?>gestionetudiant/inscription_save",
                type: "post",
                async: false,
                data: new FormData(myform[0]),
                processData: false,
                contentType: false,
                success: function (data) {
                    unwait();
                    result = isjson(data);
                    if (result && $.trim(result.status) == "success") {
                        if ($("#rediirect_option").bootstrapSwitch("state")) {
                            ajaxview('<?php echo base_url(); ?>gestionetudiant/inscription_new')
                        } else {
                            ajaxview('<?php echo base_url(); ?>gestionetudiant/inscription')
                        }
                        notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");
                    } else {
                        notify("<?php echo $this->lang->line('jsfailend'); ?>", null, "error");
                    }
                }
            });
        } catch (err) {
            alert(err);
            unwait();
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
                            $("#form_import_inscription select").select2({allowClear: true});
                            clear_select2error();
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
    
     function activate_matricule_etudiant(me){
        if($(me).is(':checked')){
            $('#etud_matricule').prop('disabled', false);
        }else{
            $('#etud_matricule').prop('disabled', true).val('');
        }
    }
    
    function pays_addnewrecord() {
        ajaxpopupform("<?php echo base_url(); ?>gestionetudiant/paysnew", false, false, "me");
    }

    function refresh_pays_list() {
        $.ajax({
            type: "POST",
            url: "<?php echo base_url() ?>gestionetudiant/refresh_pays_list",
            success: function (data) {
                result = isjson(data);
                if (result) {
                    var n = result.records.length;
                    var i = 0;
                    var opt = '<option value=""><?php echo $this->lang->line("none"); ?></option>';
                    for (i = 0; i < n; i++) {
                        opt = opt + '<option value="' + result.records[i].id + '">' + result.records[i].description + '</option>';
                    }
                    $('#idPaysnaiss').empty();
                    $('#idPaysnaiss').append(opt);
                }
            }
        });
    }

    
</script>

