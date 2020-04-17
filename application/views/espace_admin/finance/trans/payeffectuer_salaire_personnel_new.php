<div class="vd_head-section clearfix"><!-- header start -->
    <div class="vd_panel-header">
        <ul class="breadcrumb">
            <li><a href="javascript:" onclick="ajaxview('<?php echo base_url(); ?>finance/home')"><span class="fa fa-home"></span> <?php echo $this->lang->line('finance'); ?></a> </li>
            <li><a href="javascript:" onclick=""><span class="fa fa-tasks"></span> <?php echo $this->lang->line('paymenteffectuer'); ?></a> </li>
            <li class="active"><span class="fa fa-play"></span>  <?php echo $this->lang->line('salaire_personnel'); ?></li>
        </ul>

        <div class="vd_panel-menu hidden-sm hidden-xs" data-intro="<strong>Expand Control</strong><br/>To expand content page horizontally, vertically, or Both. If you just need one button just simply remove the other button code." data-step=5  data-position="left">
            <div data-action="remove-navbar" onclick="koriss_removeNavbar()" data-original-title="Remove Navigation Bar Toggle" data-toggle="tooltip" data-placement="bottom" class="remove-navbar-button menu"> <i class="fa fa-arrows-h"></i> </div>
            <div data-action="remove-header" onclick="koriss_removeHeader()" data-original-title="Remove Top Menu Toggle" data-toggle="tooltip" data-placement="bottom" class="remove-header-button menu"> <i class="fa fa-arrows-v"></i> </div>
            <div data-action="fullscreen" onclick="koriss_fullscreen()" data-original-title="Remove Navigation Bar and Top Menu Toggle" data-toggle="tooltip" data-placement="bottom" class="fullscreen-button menu"> <i class="glyphicon glyphicon-fullscreen"></i> </div>
        </div>
    </div>
</div><!-- header end -->

<div id="main_content_movement_stock" class="vd_content-section clearfix"> <!-- Main content start -->
    <h1 class="page-title">
        <i class="fa fa-bars"></i> <?php echo $this->lang->line('versementsalaire_personnel'); ?>
    </h1>
    <form class="form-horizontal" id="frm_payeffpers">
        <div class="panel widget light-widget panel-bd-top">
            <div class="panel-heading bordered">
                <h3 class="panel-title"><?php echo $this->lang->line('infogen'); ?></h3>
                <div class="vd_panel-menu">
                    <div class="menu entypo-icon" onclick="min_max(this)" > <i class="fa fa-chevron-down"></i> </div>
                    <div class="menu  entypo-icon forbiden" > <i class="fa fa-gear"></i> </div>
                    <div  class="menu entypo-icon"  onclick="ajaxview('<?php echo base_url(); ?>finance/payment_effectuer_salaire_personnel_new')" > <i class="fa fa-refresh"></i> </div>
                </div>
                <!-- vd_panel-menu --> 
            </div>
            <div class="panel-body" style="display: block;">
                <div style="margin:0;" class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="col-sm-4 control-label"><?php echo $this->lang->line("datepaie"); ?></label>
                            <div class="col-sm-8 controls">
                                <div class="input-group input-border"> 
                                    <span class="input-group-addon no-bd no-bg"><i class="fa fa-calendar"></i></span>
                                    <input id="payeffpers_date" value="<?php echo date('d/m/Y') ?>" name="date" class="datepicker no-bd validate[required]" type="text" placeholder="dd/mm/yyyy">
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-md-4 control-label"><?php echo $this->lang->line('methodepaie'); ?></label>
                            <div class="col-md-8 controls">
                                <select onchange="payeffpers_methodepaie_change(this)" id="payeffpers_methodepaie" name="methodepaie" placeholder="<?php echo $this->lang->line("methodepaie"); ?>" class="validate[required] width-100">
                                    <?php $rsmethodepaie->getSelectOption("libelle"); ?>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="col-sm-4 control-label"><?php echo $this->lang->line('bank'); ?></label>
                            <div class="col-sm-8 controls">
                                <select disabled id="payeffpers_bank"  class="width-100">
                                    <option value=""></option>
                                    <?php $rsbank->getSelectOption("compte", Null, array("solde")); ?>
                                </select>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-sm-4 control-label"><?php echo $this->lang->line('reference'); ?></label>
                            <div class="col-sm-8 controls">
                                <input disabled id="payeffpers_reference"  name="autopaie_reference" type="text" placeholder="" class="">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="panel widget light-widget panel-bd-top">
            <div class="panel-heading bordered">
                <h3 class="panel-title"><?php echo $this->lang->line('salaireimpayerselect'); ?></h3>
                <div class="vd_panel-menu">
                    <div class="menu entypo-icon" onclick="min_max(this)" > <i class="fa fa-chevron-down"></i> </div>
                    <div class="menu entypo-icon forbiden"> <i class="fa fa-gear"></i> </div>
                    <div onclick="display_tr_add_stock()" class="menu entypo-icon"> <i class="fa fa-plus"></i> </div>
                </div>
                <!-- vd_panel-menu --> 
            </div>
            <div style="padding-top:10px;" class="table-responsive">
                <table class="table table-hover" id="dt_payeffpers_unpaie">
                    <thead>
                        <tr>
                            <th class="ac" style="max-width:30px;">#</th>
                            <th><?php echo $this->lang->line('nompren'); ?></th>
                            <th>
                                <?php echo $this->lang->line('tel'); ?>
                            </th>
                            <th class="ar">
                                <?php echo $this->lang->line('netapayer'); ?>
                            </th>
                            <th class="ar">
                                <?php echo $this->lang->line('totalpaid'); ?>
                            </th>
                            <th class="ar">
                                <?php echo $this->lang->line('resteapayer'); ?>
                            </th>
                            <th class="ar">
                                <?php echo $this->lang->line('montantpaid'); ?>
                            </th>
                            <th style="max-width: 200px;" class="ac">
                                <input onchange="autopaie_select_or_unselect_all(this)" type="checkbox" />
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if ($dataset) {
                            $i =1;
                            foreach ($dataset as $row) {
                                ?>
                        <tr>
                            <td><?php echo $i++ ?></td>
                            <td><?php echo $row->nompren ?></td>
                            <td><?php echo $row->tel ?></td>
                            <td class="ar"><?php echo gl_format_number($row->montantNet) ?></td>
                            <td class="ar"><?php echo gl_format_number($row->montantPayer) ?></td>
                            <td><input class="ar montant-reste"  disabled type="text"  value="<?php echo gl_format_number($row->reste) ?>"/></td>
                            <td><input class="ar montant-payer" onkeyup="autopaie_update_montantreste(this)" disabled type="text" /></td>
                            <td><input class="checkbox" data-personnel="<?php echo $row->idPersonnel ?>" data-salaire="<?php echo $row->id ?>" data-restepayer="<?php echo gl_format_number($row->reste) ?>" onchange="autogensal_check_or_uncheck(this)" type="checkbox" /></td>
                        </tr>
                                <?php
                            }
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="panel-footer ar">
            <button onclick="ajaxview('<?php echo base_url(); ?>finance/payment_effectuer_salaire_personnel');" type="button"  class="btn btn-sm btn-primary fl"> <i class="fa fa-arrow-left"></i> <?php echo $this->lang->line('precedent'); ?></button>
            <button onclick="conf_autopaie_personnel()" type="button"  class="btn btn-sm btn-primary"> <i class="fa fa-save"></i> <?php echo $this->lang->line('save'); ?></button>
        </div>
    </form>
</div> <!-- Main content end -->

<style type="text/css">
    .vd_content-section .row {
        margin-bottom: 5px;
    }
    .list-group-item .form-group{
        margin-bottom: 0;
    }
</style>
<script type="text/javascript">
    $(document).ready(function () {
        var roleTable = $("#dt_payeffpers_unpaie").dataTable({
            "language": {"url": "<?php echo base_url(); ?>assets/plugins/dataTables/language.<?php echo $this->session->userdata('language'); ?>.js"},
            "iDisplayLength": 10000,
            "aLengthMenu": [10000]
        });
        
        $("#payment_date").datepicker({
            language: '<?php echo $this->session->userdata('language'); ?>',
            format: 'dd/mm/yyyy',
            autoclose: true
        });

        $("#frm_payeffpers select").select2({});
        clear_select2error();
    });
    
    function payeffpers_methodepaie_change(){
        if($('#payeffpers_methodepaie').val()  > 1){
            $('#payeffpers_reference').prop('disabled',false);
            $('#payeffpers_bank').prop('disabled',false);
        } else {
            $('#payeffpers_reference').prop('disabled',true);
            $('#payeffpers_bank').prop('disabled',true);
        }
    }

    function autopaie_select_or_unselect_all(me) {
        if ($(me).is(':checked')) {
            $('#dt_payeffpers_unpaie .checkbox').each(function () {
                var tr = $(this).parents('tr');
                $(this).prop('checked', true).addClass('selected-row');
                $(tr).find('.montant-reste').val('0,00');
                $(tr).find('.montant-payer').prop('disabled', false).val($(this).attr('data-restepayer'));
            });
        } else {
            $('#dt_payeffpers_unpaie .checkbox').each(function () {
                tr = $(this).parents('tr');
                $(this).prop('checked', false).removeClass('selected-row');
                $(tr).find('.montant-reste').val($(this).attr('data-restepayer'));
                $(tr).find('.montant-payer').prop('disabled', true).val('');
            });
        }
    }

    function autogensal_check_or_uncheck(me) {
        var tr = $(me).parents('tr');
        if ($(me).is(':checked')) {
            $(me).addClass('selected-row');
            $(tr).find('.montant-reste').val('0,00');
            $(tr).find('.montant-payer').prop('disabled', false).val($(me).attr('data-restepayer'));
        } else {
            $(me).removeClass('selected-row');
            $(tr).find('.montant-reste').val($(me).attr('data-restepayer'));
            $(tr).find('.montant-payer').prop('disabled', true).val('');
        }
    }

    function autopaie_get_selected_personnel_row() {
        var firstime = true, element = '[', str = '';
        $("#dt_payeffpers_unpaie .selected-row").each(function () {
            ck = $(this);//$(this).find('input[type=checkbox]');
            if (!firstime) {
                str = ',';
            } else {
                firstime = false;
            }
            element += str + '{"salaire":"' + $(ck).attr("data-salaire") + '","montant":"' + accounting.unformat($(this).parents('tr').find('.montant-payer').val()) + '"}'
        });

        return element + ']';
    }

    function conf_autopaie_personnel() {
//        if (!$("#frm_payeffpers").validationEngine("validate")) {
//            return 0;
//        }
        if (!$('#dt_payeffpers_unpaie .selected-row').length) {
            notify("<?php echo $this->lang->line('noneselectedrow'); ?>", null, "error");
            return false;
        }
        confirmbox("autopaie_personnel()");
    }

    function autopaie_personnel() {
        try {
            wait('body', 60);
            $.ajax({
                url: "<?php echo base_url(); ?>finance/payment_effectuer_salaire_personnel_save",
                type: "post",
                data: {
                    datePaie: $('#payeffpers_date').val(),
                    methode: $('#payeffpers_methodepaie').val(),
                    compte: $('#payeffpers_bank').val(),
                    reference: $('#payeffpers_reference').val(),
                    paiement: autopaie_get_selected_personnel_row()
                },
                success: function (data) {
                    unwait();
                    result = isjson(data);
                    if (result) {
                        if ($.trim(result.status) == "success") {
                            notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");
                            ajaxview('<?php echo base_url(); ?>finance/payment_effectuer_salaire_personnel');
                        } else {
                            notify("<?php echo $this->lang->line('jsfailend'); ?>", null, "error");
                        }
                    } else {
                        notify("<?php echo $this->lang->line('jsserverencountererror'); ?>", null, "error");
                    }
                }
            });
        } catch (err) {
            notify("<?php echo $this->lang->line('jsserverencountererror'); ?> : " + err, null, "error");
        }
    }

    function autopaie_update_montantreste(me) {
        var tr = $(me).parents('tr');
        mnt = accounting.unformat($(tr).find('.checkbox').attr('data-restepayer')) - accounting.unformat($(me).val());
        $(tr).find('.montant-reste').val(accounting.formatNumber(mnt, 2));
    }
    
    function autopaieemp_enabling_bank(me) {
        if ($("#autopaieemp_methodepayment").val() == "c") {
            $("#autopaie_bank").prop("disabled", true);
            $("#autopaie_reference").prop("disabled", true);
            $("#autopaie_bank").select2("val", "");
            $("#autopaie_reference").val("");
        } else {
            $("#autopaie_bank").prop("disabled", false);
            $("#autopaie_reference").prop("disabled", false);
        }
    }


</script>



