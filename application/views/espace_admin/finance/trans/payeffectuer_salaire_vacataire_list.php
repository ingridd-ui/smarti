<div class="vd_head-section clearfix"><!-- header start -->
    <div class="vd_panel-header">
        <ul class="breadcrumb">
            <li><a href="javascript:" onclick="ajaxview('<?php echo base_url(); ?>finance/home')"><span class="fa fa-home"></span> <?php echo $this->lang->line('finance'); ?></a> </li>
            <li><a href="javascript:" onclick=""><span class="fa fa-tasks"></span> <?php echo $this->lang->line('paymenteffectuer'); ?></a> </li>
            <li class="active"><span class="fa fa-play"></span>  <?php echo $this->lang->line('salaire_vacataire'); ?></li>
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
        <i class="fa fa-bars"></i> <?php echo $this->lang->line('salaire_vacataire'); ?>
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
                    <form id="pret_stockt_para" class="form-horizontal">
                        <div class="row">
                            <div class="col-xs-12 col-sm-6 col-md-6">
                                <div class="form-group">
                                    <label class="col-sm-4 control-label"><?php echo $this->lang->line("datepaie"); ?></label>
                                    <div class="col-sm-8 controls">
                                        <div class="input-group input-border"> 
                                            <span class="input-group-addon no-bd no-bg"><i class="fa fa-calendar"></i></span>
                                            <input value="<?php echo $dd ?>" id="paysalvac_date_from" name="paysalvac_date_from" class="datepicker no-bd" type="text" placeholder="<?php echo $this->lang->line("du"); ?> dd/mm/yyyy">
                                            <input value="<?php echo $df ?>" id="paysalvac_date_to" name="paysalvac_date_to" class="datepicker no-bd" type="text" placeholder="<?php echo $this->lang->line("au"); ?> dd/mm/yyyy">
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-sm-4 control-label"><?php echo $this->lang->line("modeaffichage"); ?></label>
                                    <div class="col-sm-8 controls">
                                        <select id="paysalvac_modeaffichage" name="modeaffichage" placeholder="<?php echo $this->lang->line("modeaffichage"); ?>" class="validate[required] width-100">
                                            <option value="tabulaire"><?php echo $this->lang->line("tabulaire"); ?></option>
                                            <option value="pdf">PDF</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xs-12 col-sm-6 col-md-6">
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            <div class="panel-footer ar">
                <button onclick="paysalvac_recherche()" type="button" class="btn btn-info"><i class="fa fa-search"></i> <?php echo $this->lang->line('search'); ?></button>
            </div>  
        </div>
    </div>
    <div class="panel widget light-widget panel-bd-top">
        <form class="form-horizontal" id="frm_salaire">
            <div class="panel-heading bordered">
                <h3 class="panel-title"> <span class="menu-icon"> 
                        <i class="fa fa-gears"></i> 
                    </span><?php echo $this->lang->line('listepayment'); ?></h3>
                <div class="vd_panel-menu">
                    <div  class="menu entypo-icon"  onclick="ajaxview('<?php echo base_url(); ?>finance/payment_effectuer_salaire_vacataire')" > <i class="fa fa-refresh"></i> </div>
                    <div  class="menu entypo-icon forbiden"> <i class="fa fa-minus"></i> </div>
                    <div class="menu entypo-icon forbiden"> <i class="fa fa-times"></i> </div>
                </div>
            </div>
            <div class="table-responsive">
                <div class="width-100 text-right koriss-btn-action">
                    <button onclick="paysalvac_new_paiement()" class="btn btn-primary"> <i class="fa fa-plus-square"></i> <?php echo $this->lang->line('newversement'); ?></button>
                </div>
                <?php
                if ($displaymode == 'pdf') {
                    ?>
                    <div id="report_engine_displayer" class="width-100 ks-rpt-contenair">
                        <object style='width: 100%; height: 100%;' data='<?php echo $url ?>' type='application/pdf'> <p>Not found</p></object> 
                    </div>
                    <?php
                } else {
                    ?>
                    <table class="table table-hover" id="dt_paysalvac">
                        <thead>
                            <tr>
                                <th class="ac">
                                    <input type="checkbox" onchange="check_uncheck_all(this)" value="" />
                                </th>
                                <th>
                                    <?php echo $this->lang->line('numpaie'); ?>
                                </th>
                                <th>
                                    <?php echo $this->lang->line('nompren'); ?>
                                </th>
                                <th>
                                    <?php echo $this->lang->line('tel'); ?>
                                </th>
                                <th>
                                    <?php echo $this->lang->line('periodesalaire'); ?>
                                </th>
                                <th>
                                    <?php echo $this->lang->line('reference'); ?>
                                </th>
                                <th class="ac">
                                    <?php echo $this->lang->line('datepaie'); ?>
                                </th>
                                <th class="ar">
                                    <?php echo $this->lang->line('mntpayer'); ?>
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
                                        <td class="ac">
                                            <?php if ($row->isConfirmed) { ?>
                                                -
                                            <?php } else {
                                                ?>
                                                <input class="etudiant_ck" type="checkbox" name="salaire[]" value="<?php echo $row->id ?>" />
                                            <?php }
                                            ?>
                                        </td>
                                        <td>
                                            <?php echo $row->numpaie; ?>
                                        </td>
                                        <td>
                                            <?php echo $row->nompren; ?>
                                        </td>
                                        <td>
                                            <?php echo $row->tel; ?>
                                        </td>
                                        <td>
                                            <?php echo $row->periode; ?>
                                        </td>
                                        <td>
                                            <?php echo $row->reference; ?>
                                        </td>
                                        <td class="ac">
                                            <?php echo gl_format_date($row->datePaie); ?>
                                        </td>
                                        <td class="ar">
                                            <?php echo gl_format_number($row->montantPayer); ?>
                                        </td>
                                        <td class="ac">
                                             <?php if (!$row->isConfirmed) { ?>
                                            <button type="button" class='btn btn-xs btn-danger' 
                                                        title="<?php echo $this->lang->line('delete'); ?>" 
                                                        data-reference ="<?php echo $row->reference; ?>"
                                                        data-id="<?php echo $row->id; ?>" 
                                                        data-salaire ="<?php echo $row->idSalaire; ?>"
                                                        data-amount="<?php echo $row->montantPayer; ?>" 
                                                        data-compte="<?php echo $row->idComptebank; ?>" 
                                                        id="del_row_pay_sal_<?php echo $row->id; ?>"
                                                        onclick='confdelete_payeffectuer_salaire(this)'> 
                                                    <i class='fa fa-trash-o'></i> 
                                                </button>
                                            <?php } ?>
                                            <button onclick="etatbulletin_getbulletinpdf(<?php echo $row->idSalaire; ?>)" type="button" class='btn btn-xs btn-info' title="<?php echo $this->lang->line('export_to_pdf'); ?>"> <i class='fa fa-print'></i> </button>
                                        </td>

                                    </tr>
                                    <?php
                                }
                            }
                            ?>
                        </tbody>
                    </table>
                    <?php
                }
                ?>
            </div>
        </form>
    </div>
    <div class="panel-footer al">
        <button onclick="conf_confrim_salaire()" type="button" class="btn btn-success"><i class="fa fa-thumbs-up"></i> <?php echo $this->lang->line('confirm'); ?></button>
    </div>
</div> <!-- Main content end -->
<koriss class="hide" id="koriss_rpt_bulletin_header">
    <div style="margin-bottom: 10px; background: #424242;" class="panel-heading">
        <h3 style="color: #FFF;" class="panel-title"> <span class="menu-icon"> 
                <i class="fa fa-gear"></i> 
            </span><?php echo $this->lang->line('bulletin'); ?> / PDF</h3>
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
            var oTable = $("#dt_paysalvac").dataTable({
                "language": {"url": "<?php echo base_url(); ?>assets/plugins/dataTables/language.<?php
                echo $this->session->userdata('language');
                ?>.js"},
                "iDisplayLength": 10,
                "aLengthMenu": [10, 25, 50, 100],
                "order": [[0,"desc"]]
            });
        }
        $(".datepicker").datepicker({
            language: '<?php echo $this->session->userdata('language'); ?>',
            format: 'dd/mm/yyyy',
            autoclose: true
        });
        $('#paysalvac_modeaffichage').select2()
    });
    skipreadyfunction = true;
    
    function etatbulletin_getbulletinpdf(id) {
        try {
            wait();
            $('#etatvente_montant_total').val('');
            $.ajax({
                type: "POST",
                url: "<?php echo base_url() ?>resourcehumaine/rpt_get_bulletin_vacataire_salaire",
                data: {
                    idSalaire: id,
                },
                success: function (data) {
                    result = isjson(data);
                    if (result) {
                        unwait();
                        result = isjson(data);
                        if (result) {
                            if ($.trim(result.status) == "success") {
                                popupform($('#koriss_rpt_bulletin_header').html() + '<div class="width-100 ks-rpt-contenair">' + result.view + '</div>', false, false, 'lg');
                            }
                        } else {
                            notify("<?php echo $this->lang->line('jsserverencountererror'); ?>", null, "error");
                        }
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

    function check_uncheck_all(me) {
        if ($(me).is(':checked')) {
            $('.etudiant_ck').prop('checked', true);
        } else {
            $('.etudiant_ck').prop('checked', false);
        }
    }

    function conf_confrim_salaire() {
        confirmbox('confirm_salaire()')
    }

    function confirm_salaire() {
        var myform = $("#frm_salaire");
        wait();
        try {
            $.ajax({
                url: "<?php echo base_url(); ?>finance/salaire_vacataire_confirm",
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
                        ajaxview('<?php echo base_url(); ?>finance/payment_effectuer_salaire_vacataire');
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

    function paysalvac_recherche() {
        var para = "search=1&dd=" + $('#paysalvac_date_from').val() + "&df=" + $('#paysalvac_date_to').val() + "&modeaffichage=" + $('#paysalvac_modeaffichage').val();
        ajaxview("<?php echo base_url(); ?>finance/payment_effectuer_salaire_vacataire", null, para);
    }

    function confdelete_payeffectuer_salaire(me) {
        confirmbox("delete_payeffectuer_salaire('" + $(me).attr("id") + "')", "<?php echo $this->lang->line('jsconfdeletemsg'); ?>");
    }

    function delete_payeffectuer_salaire(meID) {
        var target = $("#" + meID).attr("data-id"),
                reference = $("#" + meID).attr("data-reference"),
                amount = $("#" + meID).attr("data-amount"),
                salaire = $("#" + meID).attr("data-salaire"),
                bank = $("#" + meID).attr("data-compte");
        try {
            $.ajax({
                type: "POST",
                url: "<?php echo base_url() ?>finance/payment_effectuer_salaire_vacataire_delete",
                data: {
                    id: target,
                    reference: reference,
                    montant: amount,
                    salaire: salaire,
                    compte: bank
                },
                success: function (data) {
                    result = isjson(data);
                    if (result && $.trim(result.status) == "success") {
                        notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");
                        ajaxview('<?php echo base_url(); ?>finance/payment_effectuer_salaire_vacataire');
                    } else {
                        notify("<?php echo $this->lang->line('jsserverencountererror'); ?>", null, "warning");
                    }
                }
            });
        } catch (err) {

        }

    }

    function payment_frais_salaire() {
        ajaxpopupform("<?php echo base_url(); ?>finance/payment_effectuer_salaire_new", false, false, "lg")
    }

    function paysalvac_new_paiement() {
        ajaxview('<?php echo base_url(); ?>finance/payment_effectuer_salaire_vacataire_new');
    }

</script>

