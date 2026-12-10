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
            <li class="active"><span class="fa fa-play"></span>  <?php echo $this->lang->line('modification'); ?></li>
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
        <i class="fa fa-edit"></i> <?php echo $this->lang->line('modification'); ?>
    </h1>
    <form id="form_inscription" data-current-step="1" class="form-horizontal">
        <input type="hidden" name="id" value="<?php echo $inscription->id ?>" />
        <input type="hidden" name="etudiant" value="<?php echo $inscription->id ?>" />
        <input type="hidden" name="oldPicture" value="<?php echo $inscription->picture ?>" />
        <input type="hidden" name="annee" value="<?php echo $idAnnee ?>" />
        <input type="hidden" name="filiere" value="<?php echo $idFiliere ?>" />
        <input type="hidden" name="niveau" value="<?php echo $idNiveau ?>" />
        <input type="hidden" name="specialite" value="<?php echo $idSpecialite ?>" />
        <input type="hidden" name="type" value="<?php echo $idTypeinscription ?>" />
        <div class="row">
            <div class="col-md-12">
                <div id="inscription_steps" data-target="00" class="panel widget light-widget panel-bd-top">
                    <div class="panel-heading bordered">
                        <h3 class="panel-title"> <span class="menu-icon"> <i class="fa fa-magic"></i> </span><?php echo $this->lang->line('modification'); ?></h3>
                        <div class="vd_panel-menu">
                            <div  class="menu entypo-icon"  onclick="ajaxview('<?php echo base_url(); ?>gestionetudiant/inscription_edit', null, 'backto=<?php echo $backto ?>&etudiant=<?php echo $inscription->id ?>')" > <i class="fa fa-refresh"></i> </div>
                            <div class="menu entypo-icon forbiden"> <i class="fa fa-minus"></i> </div>
                            <div class="menu entypo-icon"> <i class="fa fa-times"></i> </div>
                        </div>
                    </div>
                    <div class="panel-body-list">

                        <div class="form-wizard condensed" id="wizard-3">
                            <ul class="nav nav-pills nav-justified">
                                <li id="step_header_1"  class="active"><a  href="javascript:" >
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
                            </ul>
                            <div class="tab-content no-bd pd-10">
                                <div id="inscription_step_1" style="min-height:340px;" class="tab-pane active">
                                    <div class="row">
                                        <div class="col-xs-12 col-sm-6 col-md-8">
                                            <div class="form-group">
                                                <label class="col-sm-4 control-label"><?php echo $this->lang->line('matricule'); ?></label>
                                                <div class="col-sm-8 controls">
                                                    <div class="input-group">
                                                        <input disabled class="validate[funcCall[validate_matricule]]" value="<?php echo $inscription->matricule ?>" name="matricule" id="etud_matricule" type="text" placeholder="<?php echo $this->lang->line('matricule'); ?>">
                                                        <span class="input-group-addon"><input onchange="activate_matricule_etudiant(this)" type="checkbox" name="update_mat" value="1" /></span> 
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="col-sm-4 control-label"><?php echo $this->lang->line('ine'); ?></label>
                                                <div class="col-sm-8 controls">
                                                    <input class="validate[maxSize[32]]" value="<?php echo isset($inscription->ine) ? html_escape($inscription->ine) : ''; ?>" name="ine" id="etud_ine" type="text" maxlength="32" placeholder="<?php echo $this->lang->line('ine'); ?>">
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="col-sm-4 control-label"><?php echo $this->lang->line('firstname'); ?></label>
                                                <div class="col-sm-8 controls">
                                                    <input value="<?php echo $inscription->nom; ?>" id="etudiant_firstname" class="validate[required, maxSize[32]]" name="nom" type="text">
                                                </div>
                                            </div>

                                            <div class="form-group">
                                                <label class="col-sm-4 control-label"><?php echo $this->lang->line('lastname'); ?></label>
                                                <div class="col-sm-8 controls">
                                                    <input value="<?php echo $inscription->prenom ?>" id="etudiant_lastname" name="prenom" type="text" class="validate[maxSize[64]]">
                                                </div>
                                            </div>

                                            <div class="form-group">
                                                <label class="col-sm-4 control-label"><?php echo $this->lang->line('birthday'); ?></label>
                                                <div class="col-sm-8 controls">
                                                    <div class="input-group input-border"> 
                                                        <span class="input-group-addon no-bd no-bg"><i class="fa fa-calendar"></i></span>
                                                        <input value="<?php echo $inscription->dateNaiss ?>" id="etudiant_birthday" name="dateNaiss" class="datepicker no-bd validate[required]]" type="text" placeholder="dd/mm/yyyy">
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="form-group">
                                                <label class="col-sm-4 control-label"><?php echo $this->lang->line('birthplace'); ?></label>
                                                <div class="col-sm-8 controls">
                                                    <input value="<?php echo $inscription->lieuNaiss ?>" id="etudiant_birthplace" name="lieuNaiss" type="text" class="validate[maxSize[32]]">
                                                </div>
                                            </div>

                                            <div class="form-group">
                                                <label class="col-sm-4 control-label"><?php echo $this->lang->line('paysnaiss'); ?></label>
                                                <div class="col-sm-8 controls">
                                                    <select id="idPaysnaiss" name="idPaysnaiss" class="width-90" placeholder="<?php echo $this->lang->line('paysnaiss'); ?>">
                                                        <option></option>
                                                        <?php $pays->getSelectOption("description", $inscription->idPaysnaiss); ?>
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
                                                        <?php $nationalite->getSelectOption("description", $inscription->idNation); ?>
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
                                                    <input value="<?php echo $inscription->tel ?>" id="etudiant_tel" name="tel" type="text" class="validate[maxSize[32]]">
                                                </div>
                                                <div class="col-sm-4 controls">
                                                    <input id="etudiant_tel2" name="tel2" value="<?php echo $inscription->tel2 ?>" type="text" class="validate[maxSize[32]]">
                                                </div>
                                            </div>

                                            <div class="form-group">
                                                <label class="col-sm-4 control-label"><?php echo $this->lang->line('email'); ?></label>
                                                <div class="col-sm-8 controls">
                                                    <input value="<?php echo $inscription->email ?>" id="etudiant_email" name="email" type="text" placeholder="example@gmail.com" class="validate[maxSize[64], custom[email]]">
                                                </div>
                                            </div>

                                        </div>
                                        <div class="col-xs-6 col-md-4">
                                            <div style="padding-left: 15px;" class="form-group">
                                                <a href="javascript:" onclick="etudiant_imgresizer()" >
                                                    <div id="user_imgpreviewcontenair" data-imgFolder = "" style="width: 184px; height: 184px; margin: 0; overflow: hidden;" class="thumbnail">
                                                        <img id="etudiant_img" width="180px" height="180px"  alt="Image !!!" src="<?php echo base_url() . 'dbfiles/etudiant_profile/' . $inscription->picture ?>" />
                                                    </div>
                                                </a>
                                                <a onclick="etudiant_imgresizer(this)" data-current-mode="select" style="width:185px; margin-top: 5px;" class="btn btn-primary btn-sm"><i class="fa fa-folder"></i>  <?php echo $this->lang->line('selectpic'); ?></a><br/>
                                                <a style="width:185px; margin-top: 5px;" onclick="deletePicture()" style="width: 184px;" class="btn btn-warning btn-sm" href="javascript:"> <span class="glyphicon glyphicon-remove"></span>  <?php echo $this->lang->line('deletepic'); ?></a>
                                            </div>
                                            <div style="padding-left: 15px;" class="vd_radio radio-success">
                                                <div class="form-group">
                                                    <input type="radio" <?php echo ($inscription->sexe == 'm') ? 'checked' : '' ?> value="m" id="etudiant_sexe_m" name="sexe">
                                                    <label for="etudiant_sexe_m"> <?php echo $this->lang->line('m'); ?></label>

                                                    <input type="radio"  <?php echo ($inscription->sexe == 'f') ? 'checked' : '' ?> value="f" id="etudiant_sexe_f" name="sexe">
                                                    <label for="etudiant_sexe_f"> <?php echo $this->lang->line('f'); ?> </label>
                                                </div>
                                            </div>
                                            <?php if (!$hasBourse) { ?>
                                            <div class="form-group">
                                                <div class="col-sm-12 controls">
                                                    <div class="vd_checkbox checkbox-success">
                                                        <input onchange="activate_bourse(this)" name="hasBourse" type="checkbox" value="1" id="hasBourse">
                                                        <label for="hasBourse"> Affecter une bourse </label>
                                                    </div>
                                                </div>
                                            </div>
                                            <select disabled id="lst_bourse" name="idBourse" class="width-100 fr validate[required]" placeholder="<?php echo $this->lang->line('bourse'); ?>">
                                                <option></option>
                                                <?php $rsBourse->getSelectOption("bourse"); ?>
                                            </select>
                                            <?php }?>
                                        </div>
                                    </div>
                                </div>
                                <div id="inscription_step_2" style="min-height:340px;" class="tab-pane">
                                    <div class="row">
                                        <div class="col-xs-12 col-sm-6 col-md-8">

                                            <div class="form-group">
                                                <label class="col-sm-4 control-label"><?php echo $this->lang->line('firstname') . " & " . $this->lang->line('lastname'); ?></label>
                                                <div class="col-sm-7 controls">
                                                    <input value="<?php echo $inscription->nomTuteur ?>" id="res_name" name="nomTuteur" type="text" class="validate[maxSize[64]]">
                                                </div>
                                            </div>

                                            <div class="form-group">
                                                <label class="col-sm-4 control-label"><?php echo $this->lang->line('occupation'); ?></label>
                                                <div class="col-sm-7 controls">
                                                    <input value="<?php echo $inscription->occupationTuteur ?>" id="res_occupation" name="occupationTuteur" type="text" class="validate[maxSize[24]]">
                                                </div>
                                            </div>

                                            <div class="form-group">
                                                <label class="col-sm-4 control-label"><?php echo $this->lang->line('relationship'); ?></label>
                                                <div class="col-sm-7 controls">
                                                    <input value="<?php echo $inscription->lienParente ?>" id="res_relationship" name="lienParente" type="text" class="validate[maxSize[16]]">
                                                </div>
                                            </div>

                                            <div class="form-group">
                                                <label class="col-sm-4 control-label"><?php echo $this->lang->line('email'); ?></label>
                                                <div class="col-sm-7 controls">
                                                    <input value="<?php echo $inscription->emailTuteur ?>" id="res_email" name="emailTuteur" type="text" class="validate[maxSize[64], custom[email]]">
                                                </div>
                                            </div>

                                            <div class="form-group">
                                                <label class="col-sm-4 control-label"><?php echo $this->lang->line('tel'); ?></label>
                                                <div class="col-sm-7 controls">
                                                    <input value="<?php echo $inscription->contactTuteur ?>" id="res_tel" name="contactTuteur" type="text" class="validate[maxSize[32]]">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-xs-6 col-md-4">
                                            <div class="form-group">
                                                <textarea id="res_addr" name="adresseDomicile" class="width-90 validate[maxSize[128]]" style="height:250px;"  placeholder="<?php echo $this->lang->line('adressedom'); ?>"><?php echo $inscription->adresseDomicile ?></textarea>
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
                                            <tbody>
                                                <?php
                                                if ($docEtudiant) {
                                                    foreach ($docEtudiant as $row) {
                                                        ?>
                                                        <tr>
                                                            <td><?php echo $row->titre ?></td>
                                                            <td><a href="<?php echo base_url() . 'dbfiles/etudiant_document/' . $row->fname ?>" download="<?php echo base_url() . 'dbfiles/etudiant_document/' . $row->fname ?>"><i class="fa fa-download"></i> <?php echo $this->lang->line('download'); ?></a></td>
                                                            <td class="ac">
                                                                <button onclick="conf_delete_doc_etud(this)" id="btn_del_doc_<?php echo $row->id ?>" data-id="<?php echo $row->id ?>" data-fname="<?php echo $row->fname ?>" type="button" class="btn btn-sm btn-danger"><i class="fa fa-trash-o"></i></button>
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
                                            <tbody>
                                                <?php
                                                if ($cursusEtudiant) {
                                                    foreach ($cursusEtudiant as $row) {
                                                        ?>
                                                        <tr> 
                                                            <td><input value="<?php echo $row->pays ?>" type="text" name="cursus_pays[]" class="cursus_pays validate[required]" /></td>
                                                            <td><input value="<?php echo $row->ville ?>" type="text" name="cursus_ville[]" class="cursus_ville validate[required]" /></td>
                                                            <td><input type="hidden" name="id_cursus[]" value="<?php echo $row->id ?>" /><input value="<?php echo $row->universite ?>" type="text" name="cursus_institut[]" class="cursus_institut validate[required]" /></td>
                                                            <td><input value="<?php echo $row->annee ?>" type="text" name="cursus_annee[]" class="cursus_annee validate[required]" /></td>
                                                            <td><input value="<?php echo $row->niveau ?>" type="text" name="cursus_niveau[]" class="cursus_niveau validate[required]" /></td>
                                                            <td><input value="<?php echo $row->filiere ?>" type="text" name="cursus_filiere[]" class="cursus_filiere validate[required]" /></td>
                                                            <td><input value="<?php echo $row->resultat ?>" type="text" name="cursus_resultat[]" class="cursus_resultat validate[required]" /></td>
                                                            <td class="ac"><button type="button" onclick="conf_delete_cursus(this)" id="btn_del_cur_<?php echo $row->id ?>" data-id="<?php echo $row->id ?>" class="btn btn-sm btn-danger"><i class="fa fa-trash-o"></i></button></td>
                                                        </tr>
                                                        <?php
                                                    }
                                                }
                                                ?>
                                            </tbody>
                                        </table>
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
        <button type="button" onclick="ajaxview('<?php echo base_url('gestionetudiant/' . $backto); ?>')" class="btn btn-default fl"><?php echo $this->lang->line('backtolist'); ?></button>
        <?php if ($hasBourse) { ?>
        <a id="btn_cancel_bourse" href="javascript:" onclick="conf_cancel_bourse()" class="btn btn-danger"><span class="menu-icon"><i class="fa fa-graduation-cap"></i></span> Annuler Bourse</a>
        <?php }?>
        <a href="javascript:" id="btn_incript_step_prevews" onclick="move_step_to($('#form_inscription').attr('data-current-step') - 1)" class="btn btn-warning prev"><span class="menu-icon"><i class="fa fa-fw fa-chevron-circle-left"></i></span><?php echo $this->lang->line('previous'); ?></a>
        <a href="javascript:" id="btn_incript_step_next" onclick="move_step_to($('#form_inscription').attr('data-current-step') * 1 + 1)" class="btn btn-primary next"><?php echo $this->lang->line('next'); ?> <span class="menu-icon"><i class="fa fa-fw fa-chevron-circle-right"></i></span></a>
    </div>
</div> <!-- Main content end -->



<script type="text/javascript">
    $(document).ready(function () {
        $("#form_inscription").validationEngine("attach", {scroll: false});
        if (!skipreadyfunction) {
            $("select").select2({allowClear: true});
            clear_select2error();
            $(".datepicker").datepicker({
                language: '<?php echo $this->session->userdata('language'); ?>',
                format: 'dd/mm/yyyy',
                autoclose: true
            });
        }
    });

    skipreadyfunction = true;
    
    function conf_cancel_bourse() {
        confirmbox('cancel_bourse()');
    }
    
    function cancel_bourse() {
        var re = "";
        $.ajax({
            type: "POST",
            async: false,
            data: {
                etudiant: '<?php echo $inscription->id ?>',
                filiere: '<?php echo $idFiliere ?>',
                niveau: '<?php echo $idNiveau ?>',
                specialite: '<?php echo $idSpecialite ?>',
                type: '<?php echo $idTypeinscription ?>',
                annee: '<?php echo $idAnnee ?>'
            },
            url: "<?php echo base_url() . 'gestionetudiant/inscription_cancel_bourse'; ?>",
            success: function (data) {
                result = isjson(data);
                if (result) {
                    notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");
                    $('#btn_cancel_bourse').remove();
                    ajaxview('<?php echo base_url(); ?>gestionetudiant/inscription_edit', null, 'backto=<?php echo $backto ?>&etudiant=<?php echo $inscription->id ?>');
                } else {
                    notify("<?php echo $this->lang->line('jsserverencountererror'); ?>", null, "error");
                }
            }
        });
        return re;
    }

    function activate_bourse(){
        if ($('#hasBourse').is(':checked')) {
            $('#lst_bourse').prop('disabled', false);
        } else {
            $('#lst_bourse').select2('val','').prop('disabled', true);
        }
        clear_select2error();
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
                '<td><input type="hidden" name="id_cursus[]" value="0"/><input type="text" name="cursus_institut[]" class="cursus_institut validate[required]" /></td>' +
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

        if (rowIndex < 1) {
            rowIndex = 1;
        }

        if (rowIndex * 1 >= 4) {
            $("#btn_incript_step_next").html("<i class='fa fa-save'></i> <?php echo $this->lang->line('save'); ?> ");
            $("#btn_incript_step_next").attr("class", "btn btn-success");
        } else {
            $("#btn_incript_step_next").html("<?php echo $this->lang->line('next'); ?><i class='fa fa-fw fa-chevron-circle-right'></i>");
            $("#btn_incript_step_next").attr("class", "btn btn-primary next");
        }

        if (rowIndex > 4) {
            rowIndex = 1;
            conf_update_inscription();
            return 0;
        }


        $("#inscription_step_" + curr).removeClass("active");
        $("#step_header_" + curr).removeClass("active");

        $("#inscription_step_" + rowIndex).addClass("active");
        $("#step_header_" + rowIndex).addClass("active");

        $("#form_inscription").attr("data-current-step", rowIndex);

    }

    function conf_update_inscription() {
        confirmbox("update_inscription()");
    }

    function update_inscription() {
        var myform = $("#form_inscription");
        wait();
        try {
            $.ajax({
                url: "<?php echo base_url(); ?>gestionetudiant/inscription_update",
                type: "post",
                async: false,
                data: new FormData(myform[0]),
                processData: false,
                contentType: false,
                success: function (data) {
                    unwait();
                    result = isjson(data);
                    if (result && $.trim(result.status) == "success") {
                        notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");
                        ajaxview('<?php echo base_url('gestionetudiant/' . $backto); ?>')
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
    function conf_delete_doc_etud(me) {
        confirmbox("delete_etudiant_doc('#" + $(me).attr('id') + "')");
    }

    function delete_etudiant_doc(me) {
        try {
            $.ajax({
                url: "<?php echo base_url(); ?>gestionetudiant/etudiant_document_delete",
                type: "post",
                data: {
                    id: $(me).attr("data-id"),
                    fname: $(me).attr("data-fname"),
                },
                success: function (data) {
                    result = isjson(data);
                    $(me).button("reset");
                    if (result) {
                        if ($.trim(result.status) == "success") {
                            $(me).parents('tr').remove();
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

    function conf_delete_cursus(me) {
        confirmbox('delete_cursus("#' + $(me).attr('id') + '")');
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

    function activate_matricule_etudiant(me) {
        if ($(me).is(':checked')) {
            $('#etud_matricule').prop('disabled', false);
        } else {
            $('#etud_matricule').prop('disabled', true).val('<?php echo $inscription->matricule ?>');
        }
    }

    function validate_matricule() {
        if (ajax_validate_matricule() == "exist") {
            return "<?php echo $this->lang->line('mat_exist'); ?>";
        }
    }

    function ajax_validate_matricule() {
        var re = "";
        $.ajax({
            type: "POST",
            async: false,
            data: {
                etudiant: '<?php echo $inscription->id ?>',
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

