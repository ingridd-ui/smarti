<div class="vd_head-section clearfix"><!-- header start -->
    <div class="vd_panel-header">
        <ul class="breadcrumb">
            <li><a href="javascript:" onclick="ajaxview('<?php echo base_url(); ?>bibliotheque/home')"><span class="fa fa-home"></span> <?php echo $this->lang->line('bibliotheque'); ?></a> </li>
            <li><a href="javascript:" onclick=""><span class="fa fa-tasks"></span> <?php echo $this->lang->line('transaction'); ?></a> </li>
            <li class="active"><span class="fa fa-play"></span>  <?php echo $this->lang->line('ajustement'); ?></li>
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
        <i class="fa fa-bars"></i> <?php echo $this->lang->line('editajust'); ?>
    </h1>
    <form class="form-horizontal" id="form_ajustement">
        <input type="hidden" name="id" value="<?php echo $ajustement->id ?>" />
        <div class="panel widget light-widget panel-bd-top">
            <div class="panel-heading bordered">
                <h3 class="panel-title"><?php echo $this->lang->line('generalite'); ?></h3>
                <div class="vd_panel-menu">
                    <div class="menu entypo-icon" onclick="min_max(this)" > <i class="fa fa-chevron-down"></i> </div>
                    <div class="menu  entypo-icon forbiden" > <i class="fa fa-gear"></i> </div>
                    <div  class="menu entypo-icon"  onclick="ajaxview('<?php echo base_url(); ?>bibliotheque/ajustement_edit',null,'id=<?php echo $ajustement->id ?>')" > <i class="fa fa-refresh"></i> </div>
                </div>
                <!-- vd_panel-menu --> 
            </div>
            <div class="panel-body" style="display: block;">
                <div  class="row">
                    <div class="col-xs-6 col-sm-6 col-md-6">

                    </div>
                    <div class="col-xs-6 col-sm-6 col-md-6">

                        <div class="form-group">
                            <label class="col-sm-5 control-label"></label>
                            <div class="col-sm-7 controls">
                                <div class="input-group"> 
                                    <span class="input-group-addon no-bd no-bg"><i class="fa fa-calendar"></i></span>
                                    <input value="<?php echo $ajustement->dateAjustement ?>" id="adjust_date"  name="adjust_date" class="datepicker input-border-btm validate[required]" type="text" placeholder="JJ/MM/AAAA">
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
                <div class="row">
                    <div class="col-xs-12 col-sm-12 col-md-12 no-padding">
                        <div class="col-sm-12 controls">
                            <textarea id="adjust_description" class="validate[required, maxSize[128]]" name="adjust_description"  placeholder="<?php echo $this->lang->line('description'); ?>"><?php echo $ajustement->description ?></textarea>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="panel widget light-widget panel-bd-top">
            <div class="panel-heading bordered">
                <h3 class="panel-title"><?php echo $this->lang->line('livreaajuste'); ?></h3>
                <div class="vd_panel-menu">
                    <div class="menu entypo-icon" onclick="min_max(this)" > <i class="fa fa-chevron-down"></i> </div>
                    <div class="menu entypo-icon forbiden"> <i class="fa fa-gear"></i> </div>
                    <div onclick="display_tr_add_stock()" class="menu entypo-icon"> <i class="fa fa-plus"></i> </div>
                </div>
                <!-- vd_panel-menu --> 
            </div>
            <div class="panel-body table-responsive" style="display: block; padding: 10px 0;">
                <table id="dt_ajustement_detail" class="table table-hover">
                    <thead>
                        <tr>
                            <th style="min-width:35%;"><?php echo $this->lang->line('livre'); ?></th>
                            <th class="ac"><?php echo $this->lang->line('qteactuelle'); ?></th>
                            <th class="ac"><?php echo $this->lang->line('qteajuste'); ?></th>
                            <th class="ac"><?php echo $this->lang->line('action'); ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr id="tr_add_stock">
                            <td>
                                <select onchange="ajustement_livre_set_default(this)" id="ajustement_livre_list" name="ajustement_livre_list" placeholder="<?php echo $this->lang->line("livre"); ?>" class="validate[required] width-100">
                                    <option></option>
                                    <?php $rsLivre->getSelectOption("livre", FALSE, array('qte')); ?>
                                </select>
                            </td>
                            <td class="ac">
                                <input class="ac validate[required]" disabled id="ajustement_quantite_actuelle" type="text" placeholder="<?php echo $this->lang->line('qteactuelle'); ?>"/>
                            </td>
                            <td class="ac">
                                <input class="ac validate[required]"  id="ajustement_qte_ajuste" type="text" placeholder="<?php echo $this->lang->line('qteajuste'); ?>"/>
                            </td>
                            <td class="ac">
                                <button type="button" onclick="ajustement_insert_row()" class="btn btn-xs btn-primary"><i class="fa fa-check"></i></button>
                            </td>
                        </tr>
                        <?php
                            if($details){
                                foreach ($details as $row) {
                        ?>
                        <tr id="tr_<?php echo $row->idLivre ?>">
                            <td><input type="hidden" name="livre[]" value="<?php echo $row->idLivre ?>" /><?php echo $row->livre ?></td>
                            <td class="ac"><input type="hidden" name="qteActuelle[]" value="<?php echo $row->qteActuelle ?>" /><?php echo $row->qteActuelle ?></td>
                            <td class="ac"><input type="hidden" name="qteAjuste[]" value="<?php echo $row->qteAjuster ?>" /><?php echo $row->qteAjuster ?></td>
                            <td>
                                <button onclick="ajustement_delete_row(this)" type="button" class="btn btn-warning btn-xs"><i class="fa fa-times"></i></button>
                            </td>
                        </tr>
                        <?php
                                }
                            }
                        ?>
                    </tbody>
                </table>

            </div>
            <div class="panel-footer ar">
                <button type="button" onclick="ajaxview('<?php echo base_url(); ?>bibliotheque/ajustement')" class="btn btn-default fl"><?php echo $this->lang->line('backtolist'); ?></button>
                <button type="button" onclick="ajustement_conf_update(1)" class="btn btn-primary"><?php echo $this->lang->line('save'); ?></button>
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
        $("#form_ajustement select").select2({allowClear: true});
        $("#ajustement_livre_list").select2({allowClear: true, minimumInputLength: 2});
        clear_select2error();
        $(".datepicker").datepicker({
            language: '<?php echo $this->session->userdata('language'); ?>',
            format: 'dd/mm/yyyy',
            autoclose: true
        });

        var roleTable = $("#dt_ajustement_detail").dataTable({
            "language": {"url": "<?php echo base_url(); ?>assets/plugins/dataTables/language.<?php echo $this->session->userdata('language'); ?>.js"},
            "iDisplayLength": 200,
            "aLengthMenu": [100, 200, 1000]
        });

    });

    function ajustement_livre_set_default() {
        $('#ajustement_quantite_actuelle').val($('#ajustement_livre_list option:selected').attr('data-qte'));
    }

    function ajustement_insert_row() {
        if (!$('#tr_add_stock').validationEngine("validate")) {
            return 0;
        }
        var tr = 'tr_' + $("#ajustement_livre_list").val();
        if ($("#" + tr).length) {
            notify("<?php echo $this->lang->line('row_exist'); ?>", null, "warning");
            return 0;
        }


        var oTable = $("#dt_ajustement_detail").dataTable();

        var a = oTable.fnAddData([
            '<td><input type="hidden" name="livre[]" value="' + $('#ajustement_livre_list').val() + '" />' + $("#ajustement_livre_list option:selected").text() + '</td>',
            '<td><input type="hidden" name="qteActuelle[]" value="' + $('#ajustement_quantite_actuelle').val() + '" /><div class="ac width-100">' + $('#ajustement_quantite_actuelle').val() + '</div></td>',
            '<td><input type="hidden" name="qteAjuste[]" value="' + $('#ajustement_qte_ajuste').val() + '" /><div class="ac width-100">' + $('#ajustement_qte_ajuste').val() + '</div></td>',
            '<td><div class="ac width-100"><button onclick="ajustement_delete_row(this)" type="button" class="btn btn-warning btn-xs"><i class="fa fa-times"></i></button></div></td>'
        ], 1);
        $(oTable.fnGetNodes(a)).attr("id", tr);
        $('#ajustement_quantite_actuelle, #ajustement_qte_ajuste').val('');
        $("#ajustement_livre_list").select2('val', '');
    }



    function ajustement_delete_row(me) {
        var oTable = $("#dt_ajustement_detail").DataTable();
        oTable.row($(me).parents("tr"))
                .remove()
                .draw();
        dt_ajustement_get_total();
    }

    function ajustement_conf_update() {
        if (!$("#dt_ajustement_detail ").length > 1) {
            notify("<?php echo $this->lang->line('add_or_select_row'); ?>", null, "warning");
            return 0;
        }

        if (!$('#adjust_description').validationEngine("validate")) {
            return 0;
        }

        confirmbox('ajustement_update()');
    }

    function ajustement_update() {
        try {
            var frm_ = $("#form_ajustement");
            var _data = new FormData(frm_[0]);
            $.ajax({
                url: "<?php echo base_url(); ?>bibliotheque/ajustement_update",
                type: "post",
                async: false,
                data: _data,
                processData: false,
                contentType: false,
                success: function (data) {
                    unwait();
                    result = isjson(data);
                    if (result && $.trim(result.status) == "success") {
                        notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");
                        ajaxview('<?php echo base_url(); ?>bibliotheque/ajustement');
                    } else {
                        notify("<?php echo $this->lang->line('jsfailend'); ?>", null, "error");
                    }
                }
            });
        } catch (err) {
            notify("<?php echo $this->lang->line('jsserverencountererror'); ?>" + err, null, "error");
        }
    }


</script>



