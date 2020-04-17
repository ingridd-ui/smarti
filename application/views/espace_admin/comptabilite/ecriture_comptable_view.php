<div class="vd_head-section clearfix"><!-- header start -->
    <div class="vd_panel-header">
        <ul class="breadcrumb">
            <li><a href="javascript:"><span class="fa fa-home"></span> <?php echo $this->lang->line('home'); ?></a> </li>
            <li><a href="javascript:"><?php echo $this->lang->line('comptabilite'); ?></a> </li>
            <li class="active"><span class="fa fa-play"></span>  <?php echo $this->lang->line('detailjournal'); ?></li>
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
        <i class="fa fa-pencil"></i> <?php echo $this->lang->line('detailjournal') . ' : ' . $this->lang->line('exercice') . ' ' . $exercice_en_cours->libelle; ?>
    </h1>
    <form class="form-horizontal" id="form_ecriture_comptable">
        <div class="panel widget light-widget panel-bd-top">
            <div class="panel-heading bordered">
                <h3 class="panel-title"><?php echo $this->lang->line('infogeneralite'); ?></h3>
                <div class="vd_panel-menu">
                    <div class="menu entypo-icon" onclick="min_max(this)" > <i class="fa fa-chevron-down"></i> </div>
                    <div class="menu  entypo-icon forbiden" > <i class="fa fa-gear"></i> </div>
                    <div  class="menu entypo-icon"  onclick='ajaxview("<?php echo base_url(); ?>comptabilite/ecriture_comptable_view", null, "id=<?php echo $journal->id ?>")' > <i class="fa fa-refresh"></i> </div>
                </div>
                <!-- vd_panel-menu --> 
            </div>
            <div class="panel-body" style="display: block;">
                <div style="margin:0;" class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="col-md-4 control-label"><?php echo $this->lang->line('exercice'); ?></label>
                            <div class="col-md-8 controls">
                                <input disabled value="<?php echo $journal->annee ?>" class="validate[required,maxSize[64]]" type="text" id="journal_numjournal" placeholder="<?php echo $this->lang->line("numjournal"); ?>">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-md-4 control-label"><?php echo $this->lang->line('numjournal'); ?></label>
                            <div class="col-md-8 controls">
                                <input disabled value="<?php echo $journal->numjournal ?>" type="text" disabled="" placeholder="<?php echo $this->lang->line('numjournal'); ?>" />
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-md-4 control-label"><?php echo $this->lang->line('dateenreg'); ?></label>
                            <div class="col-md-8 controls">
                                <input disabled value="<?php echo $journal->createdOn ?>" class="validate[required,maxSize[64]]" type="text" id="journal_numjournal" placeholder="<?php echo $this->lang->line("numjournal"); ?>">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-md-4 control-label"><?php echo $this->lang->line('enregby'); ?></label>
                            <div class="col-md-8 controls">
                                <input disabled value="<?php echo $journal->user ?>" class="validate[required,maxSize[64]]" type="text" id="journal_numjournal" placeholder="<?php echo $this->lang->line("numjournal"); ?>">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-md-4 control-label"><?php echo $this->lang->line('dateoperation'); ?></label>
                            <div class="col-md-8 controls">
                                <input disabled value="<?php echo $journal->dateOperation ?>" class="validate[required,maxSize[64]]" type="text" id="journal_numjournal" placeholder="<?php echo $this->lang->line("numjournal"); ?>">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-md-4 control-label"><?php echo $this->lang->line('typejournal'); ?></label>
                            <div class="col-md-8 controls">
                                <input disabled value="<?php echo $journal->typeJournal ?>" class="validate[required,maxSize[64]]" type="text" id="journal_numjournal" placeholder="<?php echo $this->lang->line("numjournal"); ?>">
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="col-md-4 control-label"><?php echo $this->lang->line('typeop'); ?></label>
                            <div class="col-md-8 controls">
                                <input disabled value="<?php echo $journal->typeop ?>" class="validate[required,maxSize[64]]" type="text" id="journal_numjournal" placeholder="<?php echo $this->lang->line("numjournal"); ?>">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-md-4 control-label"><?php echo $this->lang->line('codejournal'); ?></label>
                            <div class="col-md-8 controls">
                                <input disabled value="<?php echo $journal->code ?>" name="code" class="validate[maxSize[16]]" type="text" placeholder="<?php echo $this->lang->line('codejournal'); ?>" />
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-md-4 control-label"><?php echo $this->lang->line('libelle'); ?></label>
                            <div class="col-md-8 controls">
                                <textarea style="height:80px;" disabled id="ecriture_comptable_libelle" name="libelle" placeholder="<?php echo $this->lang->line('libelle'); ?>" class="required, validate[maxSize[128]]"><?php echo $journal->libelle ?></textarea>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-md-4 control-label"><?php echo $this->lang->line('numpiece'); ?></label>
                            <div class="col-md-8 controls">
                                <input disabled value="<?php echo $journal->numpiece ?>" type="text" class="validate[maxSize[32]]" id="ecriture_comptable_numpiece" name="numpiece" placeholder="<?php echo $this->lang->line('numpiece'); ?>" />
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-md-4 control-label"><?php echo $this->lang->line('reference'); ?></label>
                            <div class="col-md-8 controls">
                                <input disabled value="<?php echo $journal->reference ?>" type="text" class="validate[maxSize[64]]" id="ecriture_comptable_numpiece" name="reference" placeholder="<?php echo $this->lang->line('reference'); ?>" />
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
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $td = 0;
                        $tc = 0;
                        if ($journaldetail) {
                            foreach ($journaldetail as $row) {
                                $td += $row->debit;
                                $tc += $row->credit;
                                ?>
                                <tr id="tr_<?php echo $row->id ?>" data-debit='<?php echo $row->debit ?>' data-credit='<?php echo $row->credit ?>'
                                    data-compte='<?php echo $row->id ?>' class="ecriture_comptable-row" >
                                    <td><input type="hidden" name="compte[]" value="<?php echo $row->id ?>" /><?php echo $row->compte ?></td>
                                    <td><?php echo $row->classe ?></td>
                                    <td class="ar"><input type="hidden" name="debit[]" value="<?php echo $row->id ?>" /><?php echo ($row->debit > 0) ? gl_format_number($row->debit) : '' ?></td>
                                    <td class="ar"><input type="hidden" name="credit[]" value="<?php echo $row->id ?>" /><?php echo ($row->credit > 0) ? gl_format_number($row->credit) : '' ?></td>
                                 </tr>

    <?php }
} ?>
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
                                        <input value="<?php echo gl_format_number($journal->montant) ?>" type="text" class="form-control width-100 ar validate[equals[ecriture_comptable_totalcredit]]" readonly placeholder="0.00" name="totaldebit" id="ecriture_comptable_totaldebit">
                                    </td>
                                </tr>
                                <tr id="ecriture_comptable_montant_amt_row">
                                    <td style="vertical-align:middle;"><?php echo $this->lang->line('totalcredit'); ?></td>
                                    <td>
                                        <input value="<?php echo gl_format_number($journal->montant) ?>" type="text" class="form-control width-100 ar" placeholder="0.00" readonly name="totalcredit" id="ecriture_comptable_totalcredit">
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="panel-footer ar">
                    <button type="button" onclick="ajaxview('<?php echo base_url(); ?>comptabilite/ecriture_comptable')" class="btn btn-default fl"><?php echo $this->lang->line('backtolist'); ?></button>
                    <button type="button" onclick="journal_get_fiche_imputation()" class="btn btn-info"><i class="fa fa-file-pdf-o"></i> <?php echo $this->lang->line('ficheimputa'); ?></button>
                </div>
            </div>
        </div>
    </form>
</div> <!-- Main content end -->
<koriss class="hide" id="koriss_rpt_fiche_imputation">
    <div style="margin-bottom: 10px; background: #424242;" class="panel-heading">
        <h3 style="color: #FFF;" class="panel-title"> <span class="menu-icon"> 
                <i class="fa fa-gear"></i> 
            </span><?php echo $this->lang->line('ficheimputa'); ?> / PDF</h3>
        <div style="margin-top: 20px; margin-right: 10px;" class="vd_panel-menu">
            <div  class="menu entypo-icon forbiden" > <i class="fa fa-refresh"></i> </div>
            <div  class="menu entypo-icon forbiden"> <i class="fa fa-gear"></i> </div>
            <div  onclick="closepopupform()" class="menu entypo-icon"> <i class="fa fa-times"></i> </div>
        </div>
    </div>
</koriss>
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
    
    function journal_get_fiche_imputation(id) {
        try {
            wait();
            $.ajax({
                type: "POST",
                url: "<?php echo base_url() ?>comptabilite/ecriture_comptable_fiche_imputation",
                data: {
                    id: '<?php echo $journal->id ?>'
                },
                success: function (data) {
                    result = isjson(data);
                    if (result) {
                        unwait();
                        result = isjson(data);
                        if (result) {
                            if ($.trim(result.status) == "success") {
                                popupform($('#koriss_rpt_fiche_imputation').html() + '<div class="width-100 ks-rpt-contenair">' + result.view + '</div>', false, false, 'lg');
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

</script>



