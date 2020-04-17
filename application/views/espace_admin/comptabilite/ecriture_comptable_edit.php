<div class="vd_head-section clearfix"><!-- header start -->
    <div class="vd_panel-header">
        <ul class="breadcrumb">
            <li><a href="javascript:"><span class="fa fa-home"></span> <?php echo $this->lang->line('home'); ?></a> </li>
            <li><a href="javascript:"><?php echo $this->lang->line('comptabilite'); ?></a> </li>
            <li class="active"><span class="fa fa-play"></span>  <?php echo $this->lang->line('editjournal'); ?></li>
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
        <i class="fa fa-pencil"></i> <?php echo $this->lang->line('editjournal') . ' : ' . $this->lang->line('exercice') . ' ' . $exercice_en_cours->libelle; ?>
    </h1>
    <form class="form-horizontal" id="form_ecriture_comptable">
        <div class="panel widget light-widget panel-bd-top">
            <div class="panel-heading bordered">
                <h3 class="panel-title"><?php echo $this->lang->line('infogeneralite'); ?></h3>
                <div class="vd_panel-menu">
                    <div class="menu entypo-icon" onclick="min_max(this)" > <i class="fa fa-chevron-down"></i> </div>
                    <div class="menu  entypo-icon forbiden" > <i class="fa fa-gear"></i> </div>
                    <div  class="menu entypo-icon"  onclick='ajaxview("<?php echo base_url(); ?>comptabilite/ecriture_comptable_edit", null, "id=<?php echo $journal->id ?>")' > <i class="fa fa-refresh"></i> </div>
                </div>
                <!-- vd_panel-menu --> 
            </div>
            <div class="panel-body" style="display: block;">
                <div style="margin:0;" class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="col-md-4 control-label"><?php echo $this->lang->line('exercice'); ?></label>
                            <div class="col-md-8 controls">
                                <input type="hidden" name="id" value="<?php echo $journal->id ?>" />
                                <select id="ecriture_comptable_anneefiscale" name="anneefiscale" placeholder="<?php echo $this->lang->line("anneefiscale"); ?>" class="validate[required] width-100">
                                    <?php $exercice->getSelectOption("libelle", $journal->libelle); ?>
                                </select>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-md-4 control-label"><?php echo $this->lang->line('numjournal'); ?></label>
                            <div class="col-md-8 controls">
                                <input value="<?php echo $journal->numjournal ?>" type="text" disabled="" placeholder="<?php echo $this->lang->line('numjournal'); ?>" />
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-md-4 control-label"><?php echo $this->lang->line('dateenreg'); ?></label>
                            <div class="col-md-8 controls">
                                <div class="input-group input-border"> 
                                    <span class="input-group-addon no-bd no-bg"><i class="fa fa-calendar"></i></span>
                                    <input disabled="" value="<?php echo gl_format_date($journal->createdOn) ?>" class="validate[required] datepicker no-bd" type="text" placeholder="dd/mm/yyyy">
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-md-4 control-label"><?php echo $this->lang->line('dateoperation'); ?></label>
                            <div class="col-md-8 controls">
                                <div class="input-group input-border"> 
                                    <span class="input-group-addon no-bd no-bg"><i class="fa fa-calendar"></i></span>
                                    <input value="<?php echo gl_format_date($journal->dateOperation) ?>"  id="ecriture_comptable_date" name="dateoperation" class="validate[required] datepicker no-bd" type="text" placeholder="dd/mm/yyyy">
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="col-md-4 control-label"><?php echo $this->lang->line('typeop'); ?></label>
                            <div class="col-md-8 controls">
                                <select onchange="display_code_journal()" id="ecriture_comptable_typejournal" name="typejournal" placeholder="<?php echo $this->lang->line("typeop"); ?>" class="validate[required] width-100">
                                    <option></option>
                                    <?php $typeop->getSelectOption("libelle",$journal->idTypeoperation, array('code')); ?>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="col-md-4 control-label"><?php echo $this->lang->line('codejournal'); ?></label>
                            <div class="col-md-8 controls">
                                <input value="<?php echo $journal->code ?>" id="codejournal" name="code" class="validate[maxSize[16]]" type="text" placeholder="<?php echo $this->lang->line('codejournal'); ?>" />
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-md-4 control-label"><?php echo $this->lang->line('libelle'); ?></label>
                            <div class="col-md-8 controls">
                                <textarea style="height:70px;" rows="2" id="ecriture_comptable_libelle" name="libelle" placeholder="<?php echo $this->lang->line('libelle'); ?>" class="validate[required maxSize[160]]"><?php echo $journal->libelle ?></textarea>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-md-4 control-label"><?php echo $this->lang->line('numpiece'); ?></label>
                            <div class="col-md-8 controls">
                                <input value="<?php echo $journal->numpiece ?>" type="text" class="validate[maxSize[32]]" id="ecriture_comptable_numpiece" name="numpiece" placeholder="<?php echo $this->lang->line('numpiece'); ?>" />
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-md-4 control-label"><?php echo $this->lang->line('reference'); ?></label>
                            <div class="col-md-8 controls">
                                <input value="<?php echo $journal->reference ?>" type="text" class="validate[maxSize[64]]" id="ecriture_comptable_numpiece" name="reference" placeholder="<?php echo $this->lang->line('reference'); ?>" />
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="panel widget light-widget panel-bd-top">
            <div class="panel-heading bordered">
                <h3 class="panel-title"><?php echo $this->lang->line('compteconcerne'); ?></h3>
                <div class="vd_panel-menu">
                    <div class="menu entypo-icon" onclick="min_max(this)" > <i class="fa fa-chevron-down"></i> </div>
                </div>
                <!-- vd_panel-menu --> 
            </div>
            <div class="panel-body table-responsive" style="display: block; padding: 10px 0;">
                <table id="dt_ecriture_comptable_detail" class="table table-hover table-bordered">
                    <thead>
                        <tr>
                            <th style="min-width:35%;"><?php echo $this->lang->line('compte'); ?></th>
                            <th><?php echo $this->lang->line('classe'); ?></th>
                            <th class="ar"><?php echo $this->lang->line('montantdebit'); ?></th>
                            <th class="ar"><?php echo $this->lang->line('montantcredit'); ?></th>
                            <th class="ac"><?php echo $this->lang->line('action'); ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr id="tr_add_stock">
                            <td>
                                <select onchange="ecriture_set_default(this)" id="ecriture_comptable_compte" name="compte" placeholder="<?php echo $this->lang->line("compte"); ?>" class="width-100">
                                    <option></option>
                                    <?php $rscompte->getSelectOption("compte", FALSE, array('classe')); ?>
                                </select>
                            </td>
                            <td>
                                <input disabled id="ecriture_comptable_classe" name="classe"  type="text" placeholder="<?php echo $this->lang->line('classe'); ?>"/>
                            </td>
                            <td class="ar">
                                <input class="ar" onchange="verify_and_empty('#ecriture_comptable_credit')" id="ecriture_comptable_debit" name="debit"  type="text" placeholder="<?php echo $this->lang->line('montantdebit'); ?>"/>
                            </td>
                            <td class="ar">
                                <input class="ar" id="ecriture_comptable_credit" onchange="verify_and_empty('#ecriture_comptable_debit')" name="credit"  type="text" placeholder="<?php echo $this->lang->line('montantcredit'); ?>"/>
                            </td>
                            <td class="ac">
                                <button type="button" onclick="ecriture_comptable_insert_row()" class="btn btn-xs btn-primary"><i class="fa fa-check"></i></button>
                            </td>
                        </tr>
                        <?php 
                         $td = 0; $tc =0;
                        if($journaldetail){ 
                            foreach ($journaldetail as $row){
                                $td +=$row->debit;$tc +=$row->credit;
                                ?>
                        <tr id="tr_<?php echo $row->id ?>" data-debit='<?php echo $row->debit ?>' data-credit='<?php echo $row->credit ?>'
                            data-compte='<?php echo $row->id ?>' class="ecriture_comptable-row" >
                            <td><input type="hidden" name="compte[]" value="<?php echo $row->id ?>" /><?php echo $row->compte ?></td>
                            <td><?php echo $row->classe ?></td>
                            <td class="ar"><input type="hidden" name="debit[]" value="<?php echo $row->id ?>" /><?php echo ($row->debit > 0) ? gl_format_number($row->debit):'' ?></td>
                            <td class="ar"><input type="hidden" name="credit[]" value="<?php echo $row->id ?>" /><?php echo ($row->credit > 0) ? gl_format_number($row->credit):'' ?></td>
                            <td class="ac">
                                <button onclick="ecriture_comptable_delete_row(this)" type="button" class="btn btn-warning btn-xs"><i class="fa fa-times"></i></button>
                            </td>
                        </tr>
         
                        <?php }} ?>
                    </tbody>
                </table>

            </div>
        </div>

        <div class="panel widget light-widget panel-bd-top">
            <div class="panel-body" style="margin:0; padding: 10px 0 0 0;">
                <div style="margin:0; padding: 0;" class="row">
                    <div class="col-md-5 col-md-offset-7 no-padding">
                        <table id="ecriture_comptable_table_amt" style="margin:0;" class="table-condensed table">
                            <tbody>
                                <tr id="ecriture_comptable_montant_amt_row">
                                    <td style="vertical-align:middle;"><?php echo $this->lang->line('totaldebit'); ?></td>
                                    <td>
                                        <input value="<?php echo gl_format_number($td) ?>" type="text" class="form-control width-100 ar validate[equals[ecriture_comptable_totalcredit]]" readonly placeholder="0.00" name="totaldebit" id="ecriture_comptable_totaldebit">
                                    </td>
                                </tr>
                                <tr id="ecriture_comptable_montant_amt_row">
                                    <td style="vertical-align:middle;"><?php echo $this->lang->line('totalcredit'); ?></td>
                                    <td>
                                        <input value="<?php echo gl_format_number($tc) ?>" type="text" class="form-control width-100 ar" placeholder="0.00" readonly name="totalcredit" id="ecriture_comptable_totalcredit">
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="panel-footer ar">
                    <button type="button" onclick="ajaxview('<?php echo base_url(); ?>comptabilite/ecriture_comptable')" class="btn btn-default fl"><?php echo $this->lang->line('backtolist'); ?></button>
                    <button type="button" onclick="ecriture_comptable_conf_update(1)" class="btn btn-primary"><?php echo $this->lang->line('save'); ?></button>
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
        $("#form_ecriture_comptable select").select2({allowClear: true});
        $("#ecriture_comptable_compte").select2({allowClear: true, minimumInputLength: 2});
        clear_select2error();
        $(".datepicker").datepicker({
            language: '<?php echo $this->session->userdata('language'); ?>',
            format: 'dd/mm/yyyy',
            autoclose: true
        });

        var roleTable = $("#dt_ecriture_comptable_detail").dataTable({
            "language": {"url": "<?php echo base_url(); ?>assets/plugins/dataTables/language.<?php echo $this->session->userdata('language'); ?>.js"},
            "iDisplayLength": 200,
            "aLengthMenu": [100, 200, 1000]
        });

    });
    
    function display_code_journal(){
        $('#codejournal').val($('#ecriture_comptable_typejournal option:selected').attr('data-code'));
    }

    function ecriture_set_default() {
        $('#ecriture_comptable_classe').val($('#ecriture_comptable_compte option:selected').attr('data-classe'));
        $('#ecriture_comptable_debit, #ecriture_comptable_credit').val('');
    }

    function verify_and_empty(me) {
        $(me).val('');
    }

    function ecriture_comptable_insert_row() {
        if (!$('#ecriture_comptable_compte').val()) {
            return 0;
        }
        var tr = 'tr_' + $("#ecriture_comptable_compte").val();
        if ($("#" + tr).length) {
            notify("<?php echo $this->lang->line('row_exist'); ?>", null, "warning");
            return 0;
        }
        d = accounting.unformat($('#ecriture_comptable_debit').val());
        c = accounting.unformat($('#ecriture_comptable_credit').val());
        if ((d == c) || (d > 0 && c > 0) || d < 0 || c < 0) {
            notify("<?php echo $this->lang->line('montantincorrecte'); ?>", null, "warning");
            return 0;
        }
        var oTable = $("#dt_ecriture_comptable_detail").dataTable();
        var a = oTable.fnAddData([
            '<td><input name="compte[]" value="' + $("#ecriture_comptable_compte").val() + '" type="hidden" />' + $("#ecriture_comptable_compte option:selected").text() + '</td>',
            '<td>' + $('#ecriture_comptable_classe').val() + '</td>',
            '<td><input name="debit[]" value="' + d + '" type="hidden" /><div class="ar width-100">' + $('#ecriture_comptable_debit').val() + '</div></td>',
            '<td><input name="credit[]" value="' + c + '" type="hidden" /><div class="ar width-100">' + $('#ecriture_comptable_credit').val() + '</div></td>',
            '<td><div class="ac width-100"><button onclick="ecriture_comptable_delete_row(this)" type="button" class="btn btn-warning btn-xs"><i class="fa fa-times"></i></button></div></td>'
        ], 1);
        $(oTable.fnGetNodes(a)).attr("id", tr).attr("data-debit", d).attr("data-credit", c).addClass("ecriture_comptable-row").attr("data-compte", +$('#ecriture_comptable_compte').val());
        dt_ecriture_comptable_get_total();
        $('#ecriture_comptable_compte').select2('val', '');
        $('#ecriture_comptable_credit, #ecriture_comptable_debit, #ecriture_comptable_classe').val('');

    }

    function ecriture_comptable_delete_row(me) {
        var oTable = $("#dt_ecriture_comptable_detail").DataTable();
        oTable.row($(me).parents("tr"))
                .remove()
                .draw();
        dt_ecriture_comptable_get_total();
    }

    function ecriture_comptable_conf_update(option) {
        if (!$("#dt_ecriture_comptable_detail .ecriture_comptable-row").length) {
            notify("<?php echo $this->lang->line('add_or_select_row'); ?>", null, "warning");
            return 0;
        }
        if (!$('#form_ecriture_comptable').validationEngine("validate")) {
            return 0;
        }
        confirmbox('ecriture_comptable_update(' + option + ')');
    }

    function ecriture_comptable_update() {
        try {
            var frm_ = $("#form_ecriture_comptable");
            var _data = new FormData(frm_[0]);
            $.ajax({
                url: "<?php echo base_url(); ?>comptabilite/ecriture_comptable_update",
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
                        ajaxview('<?php echo base_url(); ?>comptabilite/ecriture_comptable');
                    } else {
                        notify("<?php echo $this->lang->line('jsfailend'); ?>", null, "error");
                    }
                }
            });
        } catch (err) {
            notify("<?php echo $this->lang->line('jsserverencountererror'); ?>" + err, null, "error");
        }
    }

    function dt_ecriture_comptable_get_total() {
        var td = 0, tc = 0;
        $("#dt_ecriture_comptable_detail .ecriture_comptable-row").each(function () {
            td += $(this).attr('data-debit') * 1;
            tc += $(this).attr('data-credit') * 1;
        });
        $('#ecriture_comptable_totaldebit').val(accounting.formatNumber(td, 2));
        $('#ecriture_comptable_totalcredit').val(accounting.formatNumber(tc, 2));
    }



</script>



