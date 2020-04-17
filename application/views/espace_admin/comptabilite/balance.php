<div class="vd_head-section clearfix"><!-- header start -->
    <div class="vd_panel-header">
        <ul class="breadcrumb">
            <li><a href="javascript:"><span class="fa fa-home"></span> <?php echo $this->lang->line('comptabilite'); ?></a> </li>
            <li class="active"><span class="fa fa-play"></span>  <?php echo $this->lang->line('balance'); ?></li>
        </ul>

        <div class="vd_panel-menu hidden-sm hidden-xs" data-intro="<strong>Expand Control</strong><br/>To expand content page horizontally, vertically, or Both. If you just need one button just simply refacturee the other button code." data-step=5  data-position="left">
            <div data-action="remove-navbar" onclick="koriss_removeNavbar()" data-original-title="Refacturee Navigation Bar Toggle" data-toggle="tooltip" data-placement="bottom" class="remove-navbar-button menu"> <i class="fa fa-arrows-h"></i> </div>
            <div data-action="remove-header" onclick="koriss_removeHeader()" data-original-title="Refacturee Top Menu Toggle" data-toggle="tooltip" data-placement="bottom" class="remove-header-button menu"> <i class="fa fa-arrows-v"></i> </div>
            <div data-action="fullscreen" onclick="koriss_fullscreen()" data-original-title="Refacturee Navigation Bar and Top Menu Toggle" data-toggle="tooltip" data-placement="bottom" class="fullscreen-button menu"> <i class="glyphicon glyphicon-fullscreen"></i> </div>
        </div>
    </div>
</div><!-- header end -->

<div id="main_content_facture" class="vd_content-section clearfix"> <!-- Main content start -->
    <h1 class="page-title">
        <i class="fa fa-bars"></i> <?php echo $this->lang->line('balance'); ?>
    </h1>
    <div class="panel widget light-widget panel-bd-top">
        <div class="panel-heading bordered">
            <h3 class="panel-title"><i class="fa fa-wrench"></i> <?php echo $this->lang->line('searchparam'); ?></h3>
            <div class="vd_panel-menu">
                <div class="menu entypo-icon" onclick="min_max(this)" > <i class="fa fa-chevron-down"></i> </div>
            </div>
        </div>
        <div class="panel-body" style="display: block; padding: 10px 0 0;">
            <div class="tab-content mgbt-xs-20">
                <div id="tab_para" class="tab-pane active">
                    <form id="frm_balance_para" class="form-horizontal">
                        <div class="row">
                            <div class="col-xs-12 col-md-5">
                                <div class="form-group">
                                    <label class="col-md-4 control-label"><?php echo $this->lang->line('exercice'); ?></label>
                                    <div class="col-md-8 controls">
                                        <select id="journal_exercice" name="exercice" placeholder="<?php echo $this->lang->line("anneefiscale"); ?>" class="validate[required] width-100">
                                            <?php $rsExo->getSelectOption("libelle"); ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-md-4 control-label"><?php echo $this->lang->line("compte"); ?></label>
                                    <div class="col-md-8 controls">
                                        <div class="input-group input-border"> 
                                            <span class="input-group-addon no-bd no-bg"><i class="fa fa-gears"></i></span>
                                            <input value="" id="balance_compte_du" name="compteDu" class="no-bd" type="text" placeholder="<?php echo $this->lang->line("du"); ?>">
                                            <input value="" id="balance_compte_au" name="compteAu" class="no-bd" type="text" placeholder="<?php echo $this->lang->line("au"); ?>">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xs-12 col-md-6">
                                <div class="form-group">
                                    <label class="col-md-4 control-label"><?php echo $this->lang->line("dateoperation"); ?></label>
                                    <div class="col-md-7 controls">
                                        <div class="input-group input-border"> 
                                            <span class="input-group-addon no-bd no-bg"><i class="fa fa-calendar"></i></span>
                                            <input value="<?php echo date('01/m/Y') ?>" id="balance_startdate" name="dateDebut" class="datepicker no-bd" type="text" placeholder="<?php echo $this->lang->line("du"); ?> dd/mm/yyyy">
                                            <input value="<?php echo date('t/m/Y') ?>" id="balance_enddate" name="dateFin" class="datepicker no-bd" type="text" placeholder="<?php echo $this->lang->line("au"); ?> dd/mm/yyyy">
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-md-4 control-label"><?php echo $this->lang->line("balancea"); ?></label>
                                    <div class="col-md-8 controls">
                                        <div class="vd_radio radio-success">
                                            <input name="ncol" id="sixecol" value="6" checked="" type="radio">
                                            <label for="sixecol"> <?php echo $this->lang->line("sixecol"); ?> </label>
                                            <input name="ncol" id="fourcol" value="4" type="radio">
                                            <label for="fourcol"> <?php echo $this->lang->line("fourcol"); ?> </label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            <div class="panel-footer ar">
                <button onclick="etatbalance_searchexcel()" type="button" class="btn btn-success"><i class="fa fa-file-excel-o"></i> <?php echo $this->lang->line('exporterexcel'); ?></button>
                <button onclick="etatjournal_searchpdf()" type="button" class="btn btn-primary"><i class="fa fa-file-pdf-o"></i> <?php echo $this->lang->line('search'); ?></button>
            </div>  
        </div>
    </div>
    <div class="panel widget light-widget panel-bd-top">
        <div class="panel-heading bordered">
            <h3 class="panel-title"> <span class="menu-icon"> 
                    <i class="fa fa-puzzle-piece"></i> 
                </span><?php echo $this->lang->line('balance'); ?></h3>
            <div class="vd_panel-menu">
                <div  class="menu entypo-icon"  onclick="ajaxview('<?php echo base_url(); ?>comptabilite/balance')" > <i class="fa fa-refresh"></i> </div>
                <div class="menu entypo-icon forbiden"> <i class="fa fa-minus"></i> </div>
                <div  class="menu entypo-icon forbiden"> <i class="fa fa-times"></i> </div>
            </div>
        </div>
        <div id="report_engine_displayer" class="width-100 ks-rpt-contenair">

        </div>
    </div>
</div> <!-- Main content end -->

<script type="text/javascript">
    jQuery(document).ready(function ($) {
        var oTable = $("#dt_journal_list, #dt_journal_import").dataTable({
            "language": {"url": "<?php echo base_url(); ?>public/plugins/dataTables/language.<?php
echo $this->session->userdata('language');
;
?>.js"},
            "iDisplayLength": 10,
            "aLengthMenu": [5, 10, 20, 50, 100]
        });
        $(".datepicker").datepicker({
            language: '<?php echo $this->session->userdata('language'); ?>',
            format: 'dd/mm/yyyy',
            autoclose: true
        });
        $("#frm_balance_para select").select2({allowClear: true});
        clear_select2error();
    });

    function etatjournal_searchpdf() {
        try {
            wait();
            $.ajax({
                type: "POST",
                url: "<?php echo base_url() ?>comptabilite/balance_search/pdf",
                data: {
                    compteDu: $("#balance_compte_du").val(),
                    compteAu: $("#balance_compte_au").val(),
                    dateDebut: $("#balance_startdate").val(),
                    dateFin: $("#balance_enddate").val(),
                    exercice: $("#journal_exercice").val(),
                    lib_exo: $("#journal_exercice option:selected").text(),
                    ncol: $('input[name=ncol]:checked').val()
                },
                success: function (data) {
                    var result = isjson(data);
                    if (result && $.trim(result.status) == "success") {
                        $("#report_engine_displayer").empty().append(result.view);
                    } else {
                        notify("<?php echo $this->lang->line('msg_server_error'); ?>", null, "error");
                    }
                    unwait();
                }
            });
        } catch (err) {
            unwait();
        }
    }
    
    function etatbalance_searchexcel(){
        var para = $('#frm_balance_para').serialize();
        window.location = '<?php echo base_url() ?>comptabilite/balance_search/excel?' + para
    }


</script>