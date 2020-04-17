<style>
    .tab-pane{
        padding-top: 15px !important;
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
            <li><a href="javascript:"><span class="fa fa-home"></span> <?php echo $this->lang->line('finance'); ?></a> </li>
            <li><a href="javascript:"> <?php echo $this->lang->line('paiementrecu'); ?></a> </li>
            <li class="active"><span class="fa fa-play"></span>  <?php echo $this->lang->line('etatcompteet'); ?></li>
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
        <i class="fa fa-bars"></i> <?php echo $this->lang->line('etatcompteet'); ?>
    </h1>
    <div class="panel widget light-widget panel-bd-top">
        <div class="panel-heading bordered">
            <h3 class="panel-title"><i class="fa fa-wrench"></i> <?php echo $this->lang->line('searchparameter'); ?></h3>
            <div class="vd_panel-menu">
                <div class="menu entypo-icon" onclick="min_max(this)" > <i class="fa fa-chevron-down"></i> </div>
            </div>
        </div>
        <div class="panel-body" style="display: block; padding: 10px 0 0;">
            <div class="tab-content mgbt-xs-20">
                <div id="tab_data" class="tab-pane active">

                    <form id="frm_etatve" class="form-horizontal">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="col-md-4 control-label"><?php echo $this->lang->line("anneescholaire"); ?></label>
                                    <div class="col-md-8 controls">
                                        <select id="ece_anneescholaire" placeholder="<?php echo $this->lang->line('anneescholaire'); ?>" class="width-100">
                                            <?php $rsAnnee->getSelectOption("description"); ?>
                                            <option value="cancel"><?php echo $this->lang->line("insannulle"); ?></option>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-md-4 control-label"><?php echo $this->lang->line("filiere"); ?></label>
                                    <div class="col-md-8 controls">
                                        <select id="ece_filiere" name="filiere" placeholder="<?php echo $this->lang->line("filiere"); ?>" class="validate[required] width-100">
                                            <option></option>
                                            <?php $rsfiliere->getSelectOption("description"); ?>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="col-md-4 control-label"><?php echo $this->lang->line("niveau"); ?></label>
                                    <div class="col-md-8 controls">
                                        <select id="ece_niveau" name="niveau" placeholder="<?php echo $this->lang->line("niveau"); ?>" class="validate[required] width-100">
                                            <option></option>
                                            <?php $rsniveau->getSelectOption("description"); ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-sm-4 control-label"><a onclick="ece_get_etudiant()" class="btn-link"><?php echo $this->lang->line('etudiant'); ?> <i class="fa fa-search"></i></a></label>
                                    <div class="col-sm-8 controls">
                                        <select id="ece_etudiant" name="etudiant" placeholder="<?php echo $this->lang->line("etudiant"); ?>" class="validate[required] width-100">
                                            <option></option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            <div class="panel-footer ar">
                <button onclick="etatece_search(this)" type="button" class="btn btn-primary"><i class="fa fa-search"></i> <?php echo $this->lang->line('search'); ?></button>
            </div>  
        </div>
    </div>

    <div class="panel widget light-widget panel-bd-top">
        <div class="panel-heading bordered">
            <h3 class="panel-title"> <span class="menu-icon"> 
                    <i class="fa fa-puzzle-piece"></i> 
                </span><?php echo $this->lang->line('searchresult'); ?></h3>
            <div class="vd_panel-menu">
                <div class=" menu entypo-icon smaller-font">
                    <div data-action="click-trigger"  class="menu-trigger"> <i class="fa fa-gear"></i> </div>
                    <div class="vd_mega-menu-content  width-xs-2  left-xs" data-action="click-target" style="display: none;">
                        <div class="child-menu">
                            <div class="content-list content-menu">
                                <ul class="list-wrapper pd-lr-10">
                                    <li> <a onclick="export_to_pdf(this)" href="javascript:"> <div class="menu-icon"><i class=" fa fa-file-pdf-o"></i></div> <div class="menu-text"><?php echo $this->lang->line('export_to_pdf'); ?></div> </a> </li>
                                    <li> <a href="javascript:"> <div class="menu-icon"><i class=" fa fa-file-excel-o"></i></div> <div class="menu-text forbiden"><?php echo $this->lang->line('export_to_excel'); ?></div> </a> </li>
                                    <li class="line"></li>
                                    <li> <a href="javascript:"> <div class="menu-icon"><i class="fa fa-refresh"></i></div> <div class="menu-text forbiden"><?php echo $this->lang->line('refresh'); ?></div> </a> </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                <div  data-redirect-link="<?php echo base_url(); ?>resultatscholaire/home" data-window-type="flatdiv" data-title="<?php echo $this->lang->line('etatmoyenne'); ?>" class="menu entypo-icon forbiden"> <i class="fa fa-minus"></i> </div>       
                <div  data-redirect-link="<?php echo base_url(); ?>resultatscholaire/home" class="menu entypo-icon forbiden"> <i class="fa fa-times"></i> </div>
            </div>
        </div>
        <div id="report_engine_displayer" class="width-100 ks-rpt-contenair">

        </div>
    </div>

    <div class="panel-footer ar">
    </div>
</div> <!-- Main content end -->


<script type="text/javascript">
    $(document).ready(function () {
        $(".datepicker").datepicker({
            language: '<?php echo $this->session->userdata('language'); ?>',
            format: 'dd/mm/yyyy',
            autoclose: true
        });

        if (!skipreadyfunction) {
            var oTable = $("#dt_lst_etudiant").dataTable({
                "language": {"url": "<?php echo base_url(); ?>assets/plugins/dataTables/language.<?php
                                            echo $this->session->userdata('language');
                                            ;
                                            ?>.js"},
                "iDisplayLength": 5,
                "aLengthMenu": [5, 10, 15, 25, 50, 100],
                "sPaginationType": "full_numbers"
            });
            $("#frm_etatve select").select2({allowClear: true});
            clear_menu_errors();
        }
    });


    skipreadyfunction = true;

    function ece_get_etudiant() {
        $('#ece_etudiant').select2('val', '').empty();
        wait();
        try {
            $.ajax({
                type: "POST",
                data: {
                    matricule: $('#ece_matricule').val(),
                    filiere: $('#ece_filiere').val(),
                    niveau: $('#ece_niveau').val(),
                    annee: $('#ece_anneescholaire').val()
                },
                url: "<?php echo base_url() ?>finance/etudiant_get_list",
                success: function (data) {
                    result = isjson(data);
                    unwait();
                    if (result) {
                        var n = result.records.length;
                        var i = 0;
                        var opt = '<option value=""></option>';
                        for (i = 0; i < n; i++) {
                            opt = opt + '<option tel="' + result.records[i].tel + '" email="' + result.records[i].email + '"  value="' + result.records[i].id + '">' + result.records[i].matricule + ' | ' + result.records[i].nompren + '</option>';
                        }
                        $('#ece_etudiant').append(opt);
                    }
                }
            });
        } catch (err) {
        }
    }

    function etatece_search() {
        if(!$('#ece_etudiant').val()>0){
            notify("<?php echo $this->lang->line('selectetud'); ?>", null, "warning");
            return 0;
        }
        try {
            wait();
            $.ajax({
                url: "<?php echo base_url(); ?>finance/etat_compte_etudiant_search/pdf",
                type: "post",
                data: {
                    filiere: $('#ece_filiere').val(),
                    idAnnee: $("#ece_anneescholaire").val(),
                    annee_txt: $("#ece_anneescholaire option:selected").text(),
                    idEtudiant: $("#ece_etudiant").val(),
                    etudant_txt: $("#ece_etudiant option:selected").text(),
                },
                success: function (data) {
                    unwait();
                    result = isjson(data);
                    if (result) {
                        if ($.trim(result.status) == "success") {
                            $("#report_engine_displayer").empty().append(result.rpt);
                        }
                    } else {
                        notify("<?php echo $this->lang->line('jsserverencountererror'); ?>", null, "error");
                    }
                }
            });
        } catch (err) {
            unwait();
            notify("<?php echo $this->lang->line('jsfailend'); ?> : " + err, null, "error");
        }
    }

</script>

