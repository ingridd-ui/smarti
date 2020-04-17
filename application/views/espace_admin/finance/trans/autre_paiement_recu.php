<div class="vd_head-section clearfix"><!-- header start -->
    <div class="vd_panel-header">
        <ul class="breadcrumb">
            <li><a href="javascript:"><span class="fa fa-home"></span> <?php echo $this->lang->line('finance'); ?></a> </li>
            <li><a href="javascript:"> <?php echo $this->lang->line('paiementrecu'); ?></a> </li>
            <li class="active"><span class="fa fa-play"></span>  <?php echo $this->lang->line('autrepaiement'); ?></li>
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
        <i class="fa fa-bars"></i> <?php echo $this->lang->line('autrepaiement'); ?>
    </h1>
    <div class="panel widget light-widget panel-bd-top">
        <div class="panel-heading bordered">
            <h3 class="panel-title"><i class="fa fa-wrench"></i> <?php echo $this->lang->line('searchparameter'); ?></h3>
            <div class="vd_panel-menu">
                <div class="menu entypo-icon" onclick="min_max(this)" > <i class="fa fa-chevron-down"></i> </div>
            </div>
        </div>
        <div class="panel-body">
            <div  class="tab-content mgbt-xs-20">
                <div id="tab_para" class="tab-pane active">
                    <form role="form" action="#" class="form-horizontal">
                        <div style="margin-top: 20px;" class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="col-md-4 control-label"><?php echo $this->lang->line('typepaie'); ?></label>
                                    <div class="col-md-8 controls">
                                        <select id="aprl_typepaie" name="typepaie" placeholder="<?php echo $this->lang->line("typepaie"); ?>" class="width-100 validate[required]">
                                            <option></option>
                                            <?php $rstypepaie->getSelectOption("libelle"); ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-md-4 control-label"><?php echo $this->lang->line("date"); ?></label>
                                    <div class="col-md-8 controls">
                                        <div class="input-group input-border"> 
                                            <span class="input-group-addon no-bd no-bg"><i class="fa fa-calendar"></i></span>
                                            <input value="<?php echo date('01/m/Y') ?>" id="lapr_startdate" name="startdate" class="datepicker no-bd" type="text" placeholder="<?php echo $this->lang->line("du"); ?> dd/mm/yyyy">
                                            <input value="<?php echo date('t/m/Y') ?>" id="lapr_enddate" name="enddate" class="datepicker no-bd" type="text" placeholder="<?php echo $this->lang->line("au"); ?> dd/mm/yyyy">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="col-md-3 control-label"><?php echo $this->lang->line("payeur"); ?></label>
                                    <div class="col-md-9 controls">
                                        <input value="" class="width-100" type="text" id="lapr_payeur" name="payeur" placeholder="<?php echo $this->lang->line("payeur"); ?>">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-md-3 control-label"><?php echo $this->lang->line("description"); ?></label>
                                    <div class="col-md-9 controls">
                                        <input value="" class="width-100" type="text" id="lapr_description" name="description" placeholder="<?php echo $this->lang->line("reglemetde"); ?>">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="panel-footer ar">
            <button onclick="autre_paiementsearch()" type="button" class="btn btn-info"><i class="fa fa-search"></i> <?php echo $this->lang->line('search'); ?></button>
        </div>  
    </div>
    <div class="panel widget light-widget panel-bd-top">
        <form class="form-horizontal" id="frm_apr">
            <div class="panel-heading bordered">
                <h3 class="panel-title"> <span class="menu-icon">
                        <i class="fa fa-puzzle-piece"></i>
                    </span><?php echo $this->lang->line('listeautrepaie'); ?></h3>
                <div class="vd_panel-menu">
                    <div  class="menu entypo-icon"  onclick="ajaxview('<?php echo base_url(); ?>finance/autre_paiement_recu')" > <i class="fa fa-refresh"></i> </div>
                    <div class="menu entypo-icon"> <i class="fa fa-minus"></i> </div>
                    <div  class="menu entypo-icon"> <i class="fa fa-times"></i> </div>
                </div>
            </div>
            <!-- Table -->
            <div class="table-responsive">
                <div class="width-100 text-right koriss-btn-action">
                    <button type="button" onclick="autre_paiementnew()" class="btn btn-primary"> <i class="fa fa-plus-square"></i> <?php echo $this->lang->line('newpaiementrecu'); ?></button>
                </div>
                <table class="table table-hover" id="lapr_datatable">
                    <thead>
                        <tr>
                            <th class="ac">
                                <input type="checkbox" onchange="check_uncheck_all(this)" value="" />
                            </th>
                            <th>
                                <?php echo $this->lang->line('numpaie'); ?>
                            </th>
                            <th>
                                <?php echo $this->lang->line('date'); ?>
                            </th>
                            <th>
                                <?php echo $this->lang->line('payeur'); ?>
                            </th>
                            <th>
                                <?php echo $this->lang->line('description'); ?>
                            </th>
                            <th class="ar">
                                <?php echo $this->lang->line('montantrecu'); ?>
                            </th>
                            <th style="max-width: 200px;" class="ac">
                                <?php echo $this->lang->line('action'); ?>
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if ($dataset) {
                            $i = 1;
                            foreach ($dataset as $row) {
                                ?>
                                <tr>
                                    <td class="ac">
                                        <?php if ($row->isConfirmed) { ?>
                                            -
                                        <?php } else {
                                            ?>
                                            <input class="etudiant_ck" type="checkbox" name="apr[]" value="<?php echo $row->id ?>" />
                                        <?php }
                                        ?>
                                    </td>
                                    <td><?php echo $row->numpaie; ?></td>
                                    <td><?php echo gl_format_date($row->datePaie) ?></td>
                                    <td><?php echo $row->payeur ?></td>
                                    <td><?php echo $row->description ?></td>
                                    <td class="ar"><?php echo gl_format_number($row->montant) ?></td>
                                    <td class="ac">
                                        <button title="<?php echo $this->lang->line('recu'); ?>" id="lapr_btn_recu_<?php echo $row->id ?>"  data-paiement='<?php echo $row->id ?>' onclick="recu_autre_paiement(this)" type="button" class="btn btn-primary btn-xs"><i class="fa fa-print"></i></button>
                                        <?php if (!$row->isConfirmed) { ?>
                                            <button title="<?php echo $this->lang->line('delete'); ?>" id="lapr_btn_del_<?php echo $row->id ?>" data-reference='<?php echo $row->reference ?>' data-compte='<?php echo $row->idComptebank ?>' data-paiement='<?php echo $row->id ?>' data-montant='<?php echo $row->montant ?>' data-='<?php echo $row->idEtudiant ?>' onclick="conf_delete_autre_paiement(this)" type="button" class="btn btn-danger btn-xs"><i class="fa fa-trash-o"></i></button>
                                        <?php } ?>
                                    </td>
                                </tr>
                                <?php
                            }
                        }
                        ?>
                    </tbody>
                </table>
            </div>
            <div class="panel-footer al">
                <button onclick="conf_confirm_apr()" type="button" class="btn btn-success"><i class="fa fa-thumbs-up"></i> <?php echo $this->lang->line('confirm'); ?></button>
            </div> 
        </form>
    </div>
</div> <!-- Main content end -->

<koriss class="hide" id="koriss_rpt_paie">
    <div style="margin-bottom: 10px; background: #424242;" class="panel-heading">
        <h3 style="color: #FFF;" class="panel-title"> <span class="menu-icon"> 
                <i class="fa fa-gear"></i> 
            </span><?php echo $this->lang->line('autrepaiement'); ?> / PDF</h3>
        <div style="margin-top: 20px; margin-right: 10px;" class="vd_panel-menu">
            <div  class="menu entypo-icon forbiden" > <i class="fa fa-refresh"></i> </div>
            <div  class="menu entypo-icon forbiden"> <i class="fa fa-gear"></i> </div>
            <div  onclick="closepopupform()" class="menu entypo-icon"> <i class="fa fa-times"></i> </div>
        </div>
    </div>
</koriss>

<script type="text/javascript">
    jQuery(document).ready(function ($) {
        $("#aprl_typepaie").select2({allowClear: true});
        if (!skipreadyfunction) {
            var oTable = $("#lapr_datatable").dataTable({
                "language": {"url": "<?php echo base_url(); ?>assets/plugins/dataTables/language.<?php
                        echo $this->session->userdata('language');
                        ?>.js"},
                "iDisplayLength": 5,
                "aLengthMenu": [5, 10, 25, 50, 100],
                "sPaginationType": "full_numbers",
                "order": [[0,"desc"]]
            });

        }
        $(".datepicker").datepicker({
            language: '<?php echo $this->session->userdata('language'); ?>',
            format: 'dd/mm/yyyy',
            autoclose: true
        });
    });
    skipreadyfunction = true;

    function check_uncheck_all(me) {
        if ($(me).is(':checked')) {
            $('.etudiant_ck').prop('checked', true);
        } else {
            $('.etudiant_ck').prop('checked', false);
        }
    }

    function conf_confirm_apr() {
        confirmbox('confirm_apr()');
    }

    function confirm_apr() {
        var myform = $("#frm_apr");
        wait();
        try {
            $.ajax({
                url: "<?php echo base_url(); ?>finance/autre_paiement_recu_confirm",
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
                        ajaxview('<?php echo base_url(); ?>finance/autre_paiement_recu');
                    } else {
                        notify("<?php echo $this->lang->line('jsfailend'); ?>", null, "warning");
                    }
                }
            });
        } catch (err) {
            alert(err);
            unwait();
        }
    }

    function autre_paiementnew() {
        ajaxpopupform("<?php echo base_url(); ?>finance/autre_paiement_recu_new", false, false, "lg");
    }

    function conf_delete_autre_paiement(me) {
        confirmbox('delete_autre_paiement("#' + $(me).attr('id') + '")');
    }

    function delete_autre_paiement(me) {
        wait();
        $.ajax({
            type: "POST",
            data: {
                paiement: $(me).attr('data-paiement'),
                montant: $(me).attr('data-montant'),
                compte: $(me).attr('data-compte'),
                reference: $(me).attr('data-reference')
            },
            url: "<?php echo base_url() . "finance/autre_paiement_recu_delete"; ?>",
            success: function (data) {
                result = isjson(data);
                unwait();
                if (result) {
                    switch ($.trim(result.status)) {
                        case "success":
                            notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");
                            ajaxview('<?php echo base_url(); ?>finance/autre_paiement_recu');
                            closepopupform();
                            break;
                        default :
                            notify("<?php echo $this->lang->line('jsfailend'); ?>", null, "error");
                            break;
                    }
                } else {
                    notify("<?php echo $this->lang->line('jsfailend'); ?>", null, "error");
                }
            }
        });
    }

    function autre_paiementsearch() {
        var para = "search=1&dd=" + $('#lapr_startdate').val() +
                "&df=" + $('#lapr_enddate').val() +
                "&typepaie=" + $('#aprl_typepaie').val() +
                "&description=" + $('#lapr_description').val() +
                "&payeur=" + $('#lapr_payeur').val();
        ajaxview("<?php echo base_url(); ?>finance/autre_paiement_recu", null, para);
    }

    function recu_autre_paiement(me) {
        try {
            wait();
            $.ajax({
                type: "POST",
                url: "<?php echo base_url() ?>finance/autre_paiement_recu_recu",
                data: {
                    paiement: $(me).attr('data-paiement')
                },
                success: function (data) {
                    var result = isjson(data);
                    if (result) {
                        switch ($.trim(result.status)) {
                            case "success":
                                popupform($('#koriss_rpt_paie').html() + '<div class="width-100 ks-rpt-contenair">' + result.view + '</div>', false, false, 'lg');
                                break;
                            default :
                                notify("<?php echo $this->lang->line('msg_fail'); ?>", null, "error");
                                break;
                        }
                    } else {
                        notify("<?php echo $this->lang->line('msg_server_error'); ?>", null, "error");
                    }
                    unwait();
                }
            });
        } catch (err) {
            unwait();
            alert(err)
        }
    }

</script>

