<div class="vd_head-section clearfix"><!-- header start -->
    <div class="vd_panel-header">
        <ul class="breadcrumb">
            <li><a href="javascript:" onclick="ajaxview('<?php echo base_url(); ?>bibliotheque/home')"><span class="fa fa-home"></span> <?php echo $this->lang->line('bibliotheque'); ?></a> </li>
            <li><a href="javascript:" onclick=""><span class="fa fa-tasks"></span> <?php echo $this->lang->line('transaction'); ?></a> </li>
            <li class="active"><span class="fa fa-play"></span>  <?php echo $this->lang->line('approvisionnement'); ?></li>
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
        <i class="fa fa-bars"></i> <?php echo $this->lang->line('newappro'); ?>
    </h1>
    <form class="form-horizontal" id="form_approvisionnement">
        <div class="panel widget light-widget panel-bd-top">
            <div class="panel-heading bordered">
                <h3 class="panel-title"><?php echo $this->lang->line('generalite'); ?></h3>
                <div class="vd_panel-menu">
                    <div class="menu entypo-icon" onclick="min_max(this)" > <i class="fa fa-chevron-down"></i> </div>
                    <div class="menu  entypo-icon forbiden" > <i class="fa fa-gear"></i> </div>
                    <div  class="menu entypo-icon"  onclick="ajaxview('<?php echo base_url(); ?>bibliotheque/approvisionnement_new')" > <i class="fa fa-refresh"></i> </div>
                </div>
                <!-- vd_panel-menu --> 
            </div>
            <div class="panel-body" style="display: block;">
                <div style="margin:0;" class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="col-md-4 control-label"><?php echo $this->lang->line('numapprovisionnement'); ?></label>
                            <div class="col-md-8 controls">
                                <input style="width:40%;" type="text" disabled="" placeholder="<?php echo $this->lang->line('autogene'); ?>" />
                                <input id="approvisionnement_formNo" name="approvisionnement_formNo" style="width:58%;" class="validate[maxSize[16]]" type="text" value="/APP/<?php echo date('Y') ?>"/>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-md-4 control-label"><?php echo $this->lang->line('date'); ?></label>
                            <div class="col-md-8 controls">
                                <div class="input-group input-border"> 
                                    <span class="input-group-addon no-bd no-bg"><i class="fa fa-calendar"></i></span>
                                    <input value="<?php echo date('d/m/Y') ?>" id="approvisionnement_date" name="approvisionnement_date" class="validate[required] datepicker no-bd" type="text" placeholder="dd/mm/yyyy">
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-md-4 control-label"><?php echo $this->lang->line('fournisseur'); ?></label>
                            <div class="col-md-8 controls">
                                <select id="approvisionnement_fsr" name="approvisionnement_fsr" placeholder="<?php echo $this->lang->line("fournisseur"); ?>" class="validate[required] width-90">
                                    <option></option>
                                    <?php $rsFsr->getSelectOption("nom"); ?>
                                </select>
                                <div style="width:8% !important;" class="btn-group">
                                    <button type="button" class="btn btn-primary dropdown-toggle btn-sm" data-toggle="dropdown">
                                        <span class="caret"></span>
                                    </button>
                                    <ul class="dropdown-menu" role="menu">
                                        <li><a onclick="fournisseur_new(this)"  href="javascript:"><i class="fa fa-plus"></i> <?php echo $this->lang->line('new'); ?></a></li>
                                        <li><a onclick="refresh_fournisseur()" href="javascript:"><i class="fa fa-refresh"></i> <?php echo $this->lang->line('refresh'); ?></a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="col-md-4 control-label"><?php echo $this->lang->line('remarque'); ?></label>
                            <div class="col-md-8 controls">
                                <textarea rows="5" id="approvisionnement_remarque" name="approvisionnement_remarque" placeholder="<?php echo $this->lang->line('remarque'); ?>" class="validate[maxSize[255]]"></textarea>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="panel widget light-widget panel-bd-top">
            <div class="panel-heading bordered">
                <h3 class="panel-title"><?php echo $this->lang->line('livreappro'); ?></h3>
                <div class="vd_panel-menu">
                    <div class="menu entypo-icon" onclick="min_max(this)" > <i class="fa fa-chevron-down"></i> </div>
                    <div class="menu entypo-icon forbiden"> <i class="fa fa-gear"></i> </div>
                    <div onclick="display_tr_add_stock()" class="menu entypo-icon"> <i class="fa fa-plus"></i> </div>
                </div>
                <!-- vd_panel-menu --> 
            </div>
            <div class="panel-body table-responsive" style="display: block;">
                <table id="dt_approvisionnement_detail" class="table table-hover">
                    <thead>
                        <tr>
                            <th style="min-width:35%;"><?php echo $this->lang->line('livre'); ?></th>
                            <th class="ac"><?php echo $this->lang->line('qte'); ?></th>
                            <th class="ar"><?php echo $this->lang->line('prixunit'); ?></th>
                            <th class="ar"><?php echo $this->lang->line('prixtotal'); ?></th>
                            <th class="ac"><?php echo $this->lang->line('action'); ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr id="tr_add_stock" class="hide">
                            <td>
                                <select onchange="approvisionnement_livre_set_default(this)" id="approvisionnement_livre_list" name="approvisionnement_livre_list" placeholder="<?php echo $this->lang->line("livre"); ?>" class="validate[required] width-100">
                                    <option></option>
                                    <?php $rsLivre->getSelectOption("livre"); ?>
                                </select>
                            </td>
                            <td class="ac">
                                <input class="ac validate[required]" onkeyup="approvisionnement_calculer_total()" id="approvisionnement_quantite" name="approvisionnement_quantite"  type="text" placeholder="<?php echo $this->lang->line('qte'); ?>"/>
                            </td>
                            <td class="ar">
                                <input class="ar validate[required]" onkeyup="approvisionnement_calculer_total()" id="approvisionnement_prixunit" name="approvisionnement_prixunit"  type="text" placeholder="<?php echo $this->lang->line('prixunit'); ?>"/>
                            </td>
                            <td class="ar">
                                <input class="ar" disabled id="approvisionnement_prixtotal" name="approvisionnement_prixtotal"  type="text" placeholder="<?php echo $this->lang->line('prixtotal'); ?>"/>
                            </td>
                            <td class="ac">
                                <button type="button" onclick="approvisionnement_insert_row()" class="btn btn-xs btn-primary"><i class="fa fa-check"></i></button>
                                <button type="button" onclick="hide_tr_add_stock()" class="btn btn-xs btn-warning"><i class="fa fa-times"></i></button>
                            </td>
                        </tr>
                    </tbody>
                </table>

            </div>
        </div>

        <div class="panel widget light-widget panel-bd-top">
            <div class="panel-body" style="margin:0; padding: 10px 0 0 0;">
                <div style="margin:0; padding: 0;" class="row">
                    <div class="col-md-5 col-md-offset-7 no-padding">
                        <table id="approvisionnement_table_amt" style="margin:0;" class="table-condensed table">
                            <tbody>
                                <tr id="approvisionnement_montant_amt_row">
                                    <td style="vertical-align:middle;"><?php echo $this->lang->line('montanttotal'); ?></td>
                                    <td>
                                        <input type="text" class="form-control width-100 ar" placeholder="0.00" disabled="" id="approvisionnement_montant_total">
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="panel-footer ar">
                    <button type="button" onclick="ajaxview('<?php echo base_url(); ?>bibliotheque/approvisionnement')" class="btn btn-default fl"><?php echo $this->lang->line('backtolist'); ?></button>
                    <button type="button" onclick="approvisionnement_conf_save(1)" class="btn btn-primary"><?php echo $this->lang->line('save'); ?></button>
                </div>
            </div>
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
        $("#form_approvisionnement select").select2({allowClear: true});
        $("#approvisionnement_livre_list").select2({allowClear: true, minimumInputLength: 2});
        clear_select2error();
        $(".datepicker").datepicker({
            language: '<?php echo $this->session->userdata('language'); ?>',
            format: 'dd/mm/yyyy',
            autoclose: true
        });

        var roleTable = $("#dt_approvisionnement_detail").dataTable({
            "language": {"url": "<?php echo base_url(); ?>assets/plugins/dataTables/language.<?php echo $this->session->userdata('language'); ?>.js"},
            "iDisplayLength": 200,
            "aLengthMenu": [100,200,1000]
        });

    });
    
    function approvisionnement_insert_row() {
        if (!$('#approvisionnement_livre_list').validationEngine("validate") || !$('#approvisionnement_quantite').validationEngine("validate") || !$('#approvisionnement_prixunit').validationEngine("validate")) {
            return 0;
        }
        var tr = 'tr_' + $("#approvisionnement_livre_list").val();
        if ($("#" + tr).length) {
            notify("<?php echo $this->lang->line('row_exist'); ?>", null, "warning");
            return 0;
        }


        var oTable = $("#dt_approvisionnement_detail").dataTable();

        var a = oTable.fnAddData([
            '<td>' + $("#approvisionnement_livre_list option:selected").text() + '</td>',
            '<td><div class="ac width-100">' + $('#approvisionnement_quantite').val() + '</div></td>',
            '<td><div class="ar width-100">' + accounting.formatNumber($('#approvisionnement_prixunit').val(), 2) + '</div></td>',
            '<td><div class="ar width-100">' + accounting.formatNumber($('#approvisionnement_prixtotal').val(), 2) + '</div></td>',
            '<td><div class="ac width-100"><button onclick="approvisionnement_delete_row(this)" type="button" class="btn btn-warning btn-xs"><i class="fa fa-times"></i></button></div></td>'
        ], 1);
        $(oTable.fnGetNodes(a)).attr("id", tr).attr("data-um", $("#approvisionnement_um ").val()).attr("data-livre", $("#approvisionnement_livre_list").val()).addClass("approvisionnement-row").attr("data-qte", +$('#approvisionnement_quantite').val()).attr('data-prixunit', accounting.unformat($('#approvisionnement_prixunit').val())).attr('data-prixtotal',accounting.unformat($('#approvisionnement_prixtotal').val()));
        hide_tr_add_stock();
        dt_approvisionnement_get_total();
    }

    function fournisseur_new() {
        ajaxpopupform("<?php echo base_url(); ?>bibliotheque/fournisseur_new", false, false, "lg");
    }
    
    function display_tr_add_stock() {
        $("#tr_add_stock").fadeIn().removeClass("hide");
        $("#tr_add_stock input").val("");
        var oTable = $("#dt_approvisionnement_detail").dataTable();
        oTable.fnPageChange(0);
    }

    function hide_tr_add_stock() {
        $("#tr_add_stock").fadeOut().addClass("hide");
    }

    function approvisionnement_delete_row(me) {
        var oTable = $("#dt_approvisionnement_detail").DataTable();
        oTable.row($(me).parents("tr"))
                .remove()
                .draw();
         dt_approvisionnement_get_total();
    }

    function approvisionnement_get_detail() {
        var rows = '[', firstime = true;
        $("#dt_approvisionnement_detail .approvisionnement-row").each(function () {
            var str = '';
            if (firstime) {
                firstime = false;
                str = ''
            } else {
                firstime = false;
                str = ','
            }
            rows += str + '{"livre":"' + $(this).attr("data-livre") + '","qte":"' + $(this).attr("data-qte") + '","prixunit":"'+ $(this).attr("data-prixunit") +'"}';
        });
        return rows + ']';
    }

    function approvisionnement_conf_save(option) {
        if (!$("#dt_approvisionnement_detail .approvisionnement-row").length) {
            notify("<?php echo $this->lang->line('add_or_select_row'); ?>", null, "warning");
            return 0;
        }

        if (!$('#form_approvisionnement').validationEngine("validate")) {
            return 0;
        }

        confirmbox('approvisionnement_save(' + option + ')');
    }

    function approvisionnement_save(option) {
        wait();
        $.ajax({
            type: "POST",
            data: {
                date: $("#approvisionnement_date").val(),
                formNo: $("#approvisionnement_formNo").val(),
                remarque: $("#approvisionnement_remarque").val(),
                fournisseur: $("#approvisionnement_fsr").val(),
                montantTotal: accounting.unformat($("#approvisionnement_montant_total").val()),
                detail: approvisionnement_get_detail()
            },
            url: "<?php echo base_url() . "bibliotheque/approvisionnement_save"; ?>",
            success: function (data) {
                unwait();
                result = isjson(data);
                if (result) {
                    switch ($.trim(result.status)) {
                        case "success":
                            notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");
                            ajaxview('<?php echo base_url(); ?>bibliotheque/approvisionnement');
                            break;
                        default :
                            notify("<?php echo $this->lang->line('jsfailend'); ?>", null, "error");
                            break;
                    }
                } else {
                    notify("<?php echo $this->lang->line('jsserverencountererror'); ?>", null, "error");
                }
            }
        });
    }
    
    function approvisionnement_calculer_total() {
        var t = accounting.unformat($('#approvisionnement_prixunit').val()) * accounting.unformat($('#approvisionnement_quantite').val());
        $('#approvisionnement_prixtotal').val(accounting.formatNumber(t, 2));
    }
    
    function dt_approvisionnement_get_total(){
        var total = 0, mnt_tva, mnt_ht, mnt_ttc, tva = $('#approvisionnement_tva_percentage').attr('data-tva')*1;
        $("#dt_approvisionnement_detail .approvisionnement-row").each(function () {
            total += $(this).attr('data-prixtotal')*1;
        });
        $('#approvisionnement_montant_total').val(accounting.formatNumber(total,2));
    }
    
    function refresh_fournisseur() {
        try {
            $.ajax({
                type: "POST",
                url: "<?php echo base_url() ?>bibliotheque/fournisseur_get_all",
                success: function (data) {
                    result = isjson(data);
                    if (result) {
                        var n = result.records.length;
                        var i = 0;
                        var opt = '<option value=""></option>';
                        for (i = 0; i < n; i++) {
                            opt = opt + '<option  value="' + result.records[i].id + '">' + result.records[i].nom + '</option>';
                        }
                        $('#approvisionnement_fsr').empty();
                        $('#approvisionnement_fsr').append(opt);
                    }
                }
            });
        } catch (err) {
        }
    }

    

</script>



