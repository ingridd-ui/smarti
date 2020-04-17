<div class="vd_head-section clearfix"><!-- header start -->
    <div class="vd_panel-header">
        <ul class="breadcrumb">
            <li><a href="javascript:" onclick="ajaxview('<?php echo base_url(); ?>finance/home')"><span class="fa fa-home"></span> <?php echo $this->lang->line('finance'); ?></a> </li>
            <li class="active"><span class="fa fa-play"></span>  <?php echo $this->lang->line('engagemenpaie'); ?></li>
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
        <i class="fa fa-bars"></i> <?php echo $this->lang->line('engagemenpaie'); ?>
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
                <div style="padding-top: 10px;" id="tab_para" class="tab-pane active">
                    <form id="frm_engagement" class="form-horizontal">
                        <div class="row">
                            <div class="col-xs-12 col-md-6">
                                <div class="form-group">
                                    <label class="col-md-4 control-label"><?php echo $this->lang->line("anneescholaire"); ?></label>
                                    <div class="col-md-8 controls">
                                        <select id="eng_annee" placeholder="<?php echo $this->lang->line("anneescholaire"); ?>" class="validate[required] width-100">
                                            <?php $rsAnnee->getSelectOption("description", NULL, array('datedebut', 'datefin')); ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-md-4 control-label"><?php echo $this->lang->line('filiere'); ?></label>
                                    <div class="col-md-8 controls">
                                        <select id="eng_filiere" name="filiere" placeholder="<?php echo $this->lang->line("filiere"); ?>" class="validate[required] width-100">
                                            <?php $rsfiliere->getSelectOption("description", $filiere); ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-md-4 control-label"><?php echo $this->lang->line('niveau'); ?></label>
                                    <div class="col-md-8 controls">
                                        <select id="eng_niveau" name="niveau" placeholder="<?php echo $this->lang->line("niveau"); ?>" class="validate[required] width-100">
                                            <?php $rsniveau->getSelectOption("description", $niveau); ?>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xs-12 col-md-6">
                                <div class="form-group">
                                    <label class="col-md-4 control-label"> <?php echo $this->lang->line('modeaffichage'); ?></label>
                                    <div class="col-md-8 controls">
                                        <select id="eng_viewmode" name="viewmode" placeholder="<?php echo $this->lang->line('viewmode'); ?>" class="validate[required] width-100">
                                            <option value="tabulaire"><?php echo $this->lang->line('tabulaire'); ?></option>
                                            <option value="pdf">PDF</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            <div class="panel-footer ar">
                <button onclick="engagement_recherche()" type="button" class="btn btn-info"><i class="fa fa-search"></i> <?php echo $this->lang->line('search'); ?></button>
            </div>  
        </div>
    </div>
    <div class="panel widget light-widget panel-bd-top">
        <form class="form-horizontal" id="frm_versement_eleve">
            <div class="panel-heading bordered">
                <h3 class="panel-title"> <span class="menu-icon"> 
                        <i class="fa fa-gears"></i> 
                    </span><?php echo $this->lang->line('listeengagement'); ?></h3>
                <div class="vd_panel-menu">
                    <div  class="menu entypo-icon"  onclick="ajaxview('<?php echo base_url(); ?>finance/engagement_paiement')" > <i class="fa fa-refresh"></i> </div>
                    <div  class="menu entypo-icon forbiden"> <i class="fa fa-minus"></i> </div>
                    <div class="menu entypo-icon forbiden"> <i class="fa fa-times"></i> </div>
                </div>
            </div>
            <div class="width-100 text-right koriss-btn-action">
                <button  type="button" onclick="engagement_eleeng_new(this)" class="btn btn-sm btn-primary"> <i class="fa fa-plus-square"></i> <?php echo $this->lang->line('newengagement'); ?></button>
            </div>
            <!-- Table -->
            <div class="table-responsive">
                <?php
                if ($displaymode == 'pdf') {
                    ?>
                    <div id="report_engine_displayer" class="width-100 ks-rpt-contenair">
                        <object style='width: 100%; height: 100%;' data='<?php echo $url ?>' type='application/pdf'> <p>Not found</p></object> 
                    </div>
                    <?php
                } else {
                    ?>
                    <table class="table table-hover" id="engagement_rec_datatable">
                        <thead>
                            <tr>
                                <th>
                                    <?php echo $this->lang->line('numengagement'); ?>
                                </th>
                                <th>
                                    <?php echo $this->lang->line('etudiant'); ?>
                                </th>
                                <th>
                                    <?php echo $this->lang->line('filiere'); ?>
                                </th>
                                <th>
                                    <?php echo $this->lang->line('datefinengagement'); ?>
                                </th>
                                <th class="ar">
                                    <?php echo $this->lang->line('resteapayer'); ?>
                                </th>
                                <th style="max-width: 200px;" class="ac">
                                    <?php echo $this->lang->line('action'); ?>
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $n = 0;
                            if ($dataset) {
                                foreach ($dataset as $row) {
                                    ?>
                                    <tr>
                                        <td>
                                            <?php echo $row->numEngagement; ?>
                                        </td>
                                        <td>
                                            <?php echo $row->nompren; ?>
                                        </td>
                                        <td>
                                            <?php echo $row->filiere; ?>
                                        </td>
                                        <td>
                                            <?php echo $row->dateFin; ?>
                                        </td>
                                        <td class="ar">
                                            <?php echo $row->solde; ?>
                                        </td>
                                        <td class="ac">
                                            <div class="ac width-100">
                                                <button type="button" class='btn btn-xs btn-info' 
                                                        title="<?php echo $this->lang->line('recu_engagement'); ?>" 
                                                        data-id="<?php echo $row->id; ?>" 
                                                        id="print_row_engagement_el_<?php echo $row->id; ?>"
                                                        onclick='print_engagement_eleve(this)'> 
                                                    <i class='fa fa-print'></i> 
                                                </button>
                                                <button type="button" class='btn btn-xs btn-primary' 
                                                        title="<?php echo $this->lang->line('edit'); ?>" 
                                                        data-id="<?php echo $row->id; ?>" 
                                                        id="edit_row_engagement_el_<?php echo $row->id; ?>"
                                                        onclick='edit_engagement_eleve(this)'> 
                                                    <i class='fa fa-edit'></i> 
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php
                                }
                            }
                            ?>
                        </tbody>
                    </table>
                <?php } ?>
            </div>
        </form>
        <div class="panel-footer al">
        </div> 
    </div> 
</div>
<koriss class="hide" id="koriss_rptrecupaie_header">
    <div style="margin-bottom: 10px; background: #424242;" class="panel-heading">
        <h3 style="color: #FFF;" class="panel-title"> <span class="menu-icon"> 
                <i class="fa fa-gear"></i> 
            </span><?php echo $this->lang->line('recu_engagement'); ?> / PDF</h3>
        <div style="margin-top: 20px; margin-right: 10px;" class="vd_panel-menu">
            <div  class="menu entypo-icon forbiden" > <i class="fa fa-refresh"></i> </div>
            <div  class="menu entypo-icon forbiden"> <i class="fa fa-gear"></i> </div>
            <div  onclick="closepopupform()" class="menu entypo-icon"> <i class="fa fa-times"></i> </div>
        </div>
    </div>
</koriss>
<script type="text/javascript">
    jQuery(document).ready(function ($) {
        if (!skipreadyfunction) {
            var oTable = $("#engagement_rec_datatable").DataTable({
                "language": {"url": "<?php echo base_url(); ?>assets/plugins/dataTables/language.<?php echo $this->session->userdata('language'); ?>.js"},
                "iDisplayLength": 10,
                "aLengthMenu": [10, 25, 50, 100],
                "order": [[0, "desc"]]
            });
        }
        $("#frm_engagement select").select2({allowClear: true});
        clear_menu_errors();
        $(".datepicker").datepicker({
            language: '<?php echo $this->session->userdata('language'); ?>',
            format: 'dd/mm/yyyy',
            autoclose: true
        });
    });
    skipreadyfunction = true;

    function engagement_recherche() {
        var para = "search=1&annee=" + $('#eng_annee').val() +
                "&annee_txt=" + $('#eng_annee option:selected').text() +
                "&filiere=" + $('#eng_filiere').val() +
                "&filiere_txt=" + $('#eng_filiere option:selected').text() +
                "&niveau=" + $('#eng_niveau').val() +
                "&niveau_txt=" + $('#eng_niveau option:selected').text() +
                "&displaymode=" + $('#eng_viewmode').val();
        ajaxview("<?php echo base_url(); ?>finance/engagement_paiement", null, para);
    }

    function diplome_attestation_parameter(me) {
        ajaxpopupform("<?php echo base_url(); ?>gestioneleve/attestation_setting_para", false, false, "me");
    }

    function print_engagement_eleve(me) {
        try {
            wait();
            $.ajax({
                url: "<?php echo base_url(); ?>finance/engagement_attestation_pdf/pdf",
                type: "post",
                data: {
                    id: $(me).attr('data-id')
                },
                success: function (data) {
                    unwait();
                    result = isjson(data);
                    if (result) {
                        if ($.trim(result.status) == "success") {
                            popupform($('#koriss_rptrecupaie_header').html() + '<div class="width-100 ks-rpt-contenair">' + result.rpt + '</div>', false, false, 'lg');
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

    function edit_engagement_eleve(me) {
        ajaxview("<?php echo base_url(); ?>finance/engagement_paiement_edit", null, "id=" + $(me).attr("data-id"));
    }

    function engagement_eleeng_new(me) {
        ajaxview("<?php echo base_url(); ?>finance/engagement_paiement_new");
    }

</script>

