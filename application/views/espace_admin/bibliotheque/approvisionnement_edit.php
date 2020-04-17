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
        <i class="fa fa-bars"></i> <?php echo $this->lang->line('editappro'); ?>
    </h1>
    <form class="form-horizontal" id="form_approvisionnement">
        <div class="panel widget light-widget panel-bd-top">
            <div class="panel-heading bordered">
                <h3 class="panel-title"><?php echo $this->lang->line('generalite'); ?></h3>
                <div class="vd_panel-menu">
                    <div class="menu entypo-icon" onclick="min_max(this)" > <i class="fa fa-chevron-down"></i> </div>
                    <div class="menu  entypo-icon forbiden" > <i class="fa fa-gear"></i> </div>
                    <div  class="menu entypo-icon"  onclick="ajaxview('<?php echo base_url(); ?>bibliotheque/approvisionnement_edit',null,'id=<?php echo $appro->id ?>')" > <i class="fa fa-refresh"></i> </div>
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
                                <input id="appro_formNo" name="appro_formNo" style="width:58%;" class="validate[maxSize[16]]" type="text" value="<?php echo $appro->formNo ?>"/>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-md-4 control-label"><?php echo $this->lang->line('date'); ?></label>
                            <div class="col-md-8 controls">
                                <div class="input-group input-border"> 
                                    <span class="input-group-addon no-bd no-bg"><i class="fa fa-calendar"></i></span>
                                    <input value="<?php echo gl_format_date($appro->dateAppro) ?>" id="appro_date" name="appro_date" class="validate[required] datepicker no-bd" type="text" placeholder="dd/mm/yyyy">
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-md-4 control-label"><?php echo $this->lang->line('fournisseur'); ?></label>
                            <div class="col-md-8 controls">
                                <select id="appro_fsr" name="appro_fsr" placeholder="<?php echo $this->lang->line("fournisseur"); ?>" class="validate[required] width-90">
                                    <option></option>
                                    <?php $rsFsr->getSelectOption("nom",$appro->idFournisseur); ?>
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
                                <textarea rows="3" id="appro_remarque" name="appro_remarque" placeholder="<?php echo $this->lang->line('remarque'); ?>" class="validate[maxSize[255]]"><?php echo $appro->remarque ?></textarea>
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
                <table id="dt_appro_detail" class="table table-hover">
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
                                <select id="appro_livre_list" name="appro_livre_list" placeholder="<?php echo $this->lang->line("livre"); ?>" class="validate[required] width-100">
                                    <option></option>
                                    <?php $rsLivre->getSelectOption("livre"); ?>
                                </select>
                            </td>
                            <td class="ac">
                                <input class="ac validate[required]" onkeyup="appro_calculer_total()" id="appro_quantite" name="appro_quantite"  type="text" placeholder="<?php echo $this->lang->line('qte'); ?>"/>
                            </td>
                            <td class="ar">
                                <input class="ar validate[required]" onkeyup="appro_calculer_total()" id="appro_prixunit" name="appro_prixunit"  type="text" placeholder="<?php echo $this->lang->line('prixunit'); ?>"/>
                            </td>
                            <td class="ar">
                                <input class="ar" disabled id="appro_prixtotal" name="appro_prixtotal"  type="text" placeholder="<?php echo $this->lang->line('prixtotal'); ?>"/>
                            </td>
                            <td class="ac">
                                <button type="button" onclick="appro_insert_row()" class="btn btn-xs btn-primary"><i class="fa fa-check"></i></button>
                                <button type="button" onclick="hide_tr_add_stock()" class="btn btn-xs btn-warning"><i class="fa fa-times"></i></button>
                            </td>
                        </tr>
                        <?php   
                            if($appro_detail){
                                foreach ($appro_detail as $row) {
                        ?>
                        <tr class="approvisionnement-row" id="tr_<?php echo $row->idLivre ?>" data-qte="<?php echo $row->qte ?>" data-livre="<?php echo $row->idLivre ?>" data-prixunit="<?php echo $row->prixUnit ?>" data-prixtotal="<?php echo $row->prixUnit*$row->qte ?>" >
                            <td><?php echo $row->livre ?></td>
                            <td class="ac"><?php echo $row->qte ?></td>
                            <td class="ar"><?php echo gl_format_number($row->prixUnit) ?></td>
                            <td class="ar"><?php echo gl_format_number($row->total) ?></td>
                            <td class="ac">
                                <button title="<?php echo $this->lang->line('delete'); ?>"class="btn btn-xs btn-danger" onclick="appro_delete_row(this)"> <i class="fa fa-times"></i> </button>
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

        <div class="panel widget light-widget panel-bd-top">
            <div class="panel-body" style="margin:0; padding: 10px 0 0 0;">
                <div style="margin:0; padding: 0;" class="row">
                    <div class="col-md-5 col-md-offset-7 no-padding">
                        <table id="appro_table_amt" style="margin:0;" class="table-condensed table">
                            <tbody>
                                <tr id="appro_montant_amt_row">
                                    <td style="vertical-align:middle;"><?php echo $this->lang->line('montanttotal'); ?></td>
                                    <td>
                                        <input value="<?php echo gl_format_number($appro->montantNet) ?>" type="text" class="form-control width-100 ar" placeholder="0.00" disabled="" id="appro_montant_total">
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="panel-footer ar">
                    <button type="button" onclick="ajaxview('<?php echo base_url(); ?>bibliotheque/approvisionnement')" class="btn btn-default fl"><?php echo $this->lang->line('backtolist'); ?></button>
                    <button type="button" onclick="appro_conf_update(1)" class="btn btn-primary"><?php echo $this->lang->line('save'); ?></button>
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
        $("#appro_livre_list").select2({allowClear: true, minimumInputLength: 2});
        clear_select2error();
        $(".datepicker").datepicker({
            language: '<?php echo $this->session->userdata('language'); ?>',
            format: 'dd/mm/yyyy',
            autoclose: true
        });

        var roleTable = $("#dt_appro_detail").dataTable({
            "language": {"url": "<?php echo base_url(); ?>assets/plugins/dataTables/language.<?php echo $this->session->userdata('language'); ?>.js"},
            "iDisplayLength": 200,
            "aLengthMenu": [100,200,1000]
        });

    });
    
    function appro_insert_row() {
        if (!$('#appro_livre_list').validationEngine("validate") || !$('#appro_quantite').validationEngine("validate") || !$('#appro_prixunit').validationEngine("validate")) {
            return 0;
        }
        var tr = 'tr_' + $("#appro_livre_list").val();
        if ($("#" + tr).length) {
            notify("<?php echo $this->lang->line('row_exist'); ?>", null, "warning");
            return 0;
        }

        var oTable = $("#dt_appro_detail").dataTable();

        var a = oTable.fnAddData([
            '<td>' + $("#appro_livre_list option:selected").text() + '</td>',
            '<td><div class="ac width-100">' + $('#appro_quantite').val() + '</div></td>',
            '<td><div class="ar width-100">' + accounting.formatNumber($('#appro_prixunit').val(), 2) + '</div></td>',
            '<td><div class="ar width-100">' + accounting.formatNumber($('#appro_prixtotal').val(), 2) + '</div></td>',
            '<td><div class="ac width-100"><button onclick="appro_delete_row(this)" type="button" class="btn btn-warning btn-xs"><i class="fa fa-times"></i></button></div></td>'
        ], 1);
        $(oTable.fnGetNodes(a)).attr("id", tr).attr("data-um", $("#appro_um ").val()).attr("data-livre", $("#appro_livre_list").val()).addClass("approvisionnement-row").attr("data-qte", +$('#appro_quantite').val()).attr('data-prixunit', accounting.unformat($('#appro_prixunit').val())).attr('data-prixtotal',accounting.unformat($('#appro_prixtotal').val()));
        hide_tr_add_stock();
        dt_appro_get_total();
    }

    function fournisseur_new() {
        ajaxpopupform("<?php echo base_url(); ?>bibliotheque/fournisseur_new", false, false, "lg");
    }
    
    function display_tr_add_stock() {
        $("#tr_add_stock").fadeIn().removeClass("hide");
        $("#tr_add_stock input").val("");
        var oTable = $("#dt_appro_detail").dataTable();
        oTable.fnPageChange(0);
    }

    function hide_tr_add_stock() {
        $("#tr_add_stock").fadeOut().addClass("hide");
    }

    function appro_delete_row(me) {
        var oTable = $("#dt_appro_detail").DataTable();
        oTable.row($(me).parents("tr"))
                .remove()
                .draw();
         dt_appro_get_total();
    }

    function appro_get_detail() {
        var rows = '[', firstime = true;
        $("#dt_appro_detail .approvisionnement-row").each(function () {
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

    function appro_conf_update(option) {
        if (!$("#dt_appro_detail .approvisionnement-row").length) {
            notify("<?php echo $this->lang->line('add_or_select_row'); ?>", null, "warning");
            return 0;
        }

        if (!$('#form_approvisionnement').validationEngine("validate")) {
            return 0;
        }

        confirmbox('appro_update(' + option + ')');
    }

    function appro_update(option) {
        wait();
        $.ajax({
            type: "POST",
            data: {
                id: '<?php echo $appro->id ?>',
                date: $("#appro_date").val(),
                formNo: $("#appro_formNo").val(),
                remarque: $("#appro_remarque").val(),
                fournisseur: $("#appro_fsr").val(),
                montantTotal: accounting.unformat($("#appro_montant_total").val()),
                detail: appro_get_detail()
            },
            url: "<?php echo base_url() . "bibliotheque/approvisionnement_update"; ?>",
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

    function appro_calculer_total() {
        var t = accounting.unformat($('#appro_prixunit').val()) * accounting.unformat($('#appro_quantite').val());
        $('#appro_prixtotal').val(accounting.formatNumber(t, 2));
    }
    
    function dt_appro_get_total(){
        var total = 0;
        $("#dt_appro_detail .approvisionnement-row").each(function () {
            total += $(this).attr('data-prixtotal')*1;
        });
        $('#appro_montant_total').val(accounting.formatNumber(total,2));
                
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
                        $('#appro_fsr').empty();
                        $('#appro_fsr').append(opt);
                    }
                }
            });
        } catch (err) {
        }
    }

    

</script>



