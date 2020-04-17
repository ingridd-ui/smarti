<div class="vd_head-section clearfix"><!-- header start -->
    <div class="vd_panel-header">
        <ul class="breadcrumb">
            <li><a href="javascript:"><span class="fa fa-home"></span> <?php echo $this->lang->line('home'); ?></a> </li>
            <li><a href="javascript:"><?php echo $this->lang->line('comptabilite'); ?></a> </li>
            <li class="active"><span class="fa fa-play"></span>  <?php echo $this->lang->line('ecriturecomptable'); ?></li>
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
        <i class="fa fa-bars"></i> <?php echo $this->lang->line('ecriturecomptable') . ' : ' . $this->lang->line('exercice') . ' ' . $exercice_en_cours->libelle; ?>
    </h1>
    <form id="frm_journal_liste" role="form" action="#" class="form-horizontal">
        <div class="panel widget light-widget panel-bd-top">
            <div class="panel-heading bordered">
                <h3 class="panel-title"><i class="fa fa-wrench"></i> <?php echo $this->lang->line('searchparam'); ?></h3>
                <div class="vd_panel-menu">
                    <div class="menu entypo-icon" onclick="min_max(this)" > <i class="fa fa-chevron-down"></i> </div>
                </div>
            </div>
            <div class="panel-body" style="display: block; padding: 10px 0 0;">
                <div  class="tab-content mgbt-xs-20">
                    <div id="tab_para" class="tab-pane active">
                        <div style="margin-top: 20px;" class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="col-md-5 control-label"><?php echo $this->lang->line('exercice'); ?></label>
                                    <div class="col-md-7 controls">
                                        <select id="journal_exercice"  placeholder="<?php echo $this->lang->line("anneefiscale"); ?>" class="validate[required] width-100">
                                            <?php $rsExercice->getSelectOption("libelle", $exercice); ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-md-5 control-label"><?php echo $this->lang->line('dateoperation'); ?></label>
                                    <div class="col-md-7 controls">
                                        <div class="input-group input-border"> 
                                            <span class="input-group-addon no-bd no-bg"><i class="fa fa-calendar"></i></span>
                                            <input id="journal_startdate" value="<?php echo $dd ?>" class="datepicker no-bd" type="text" placeholder="<?php echo $this->lang->line("du"); ?> dd/mm/yyyy">
                                            <input id="journal_enddate" value="<?php echo $df ?>" class="datepicker no-bd" type="text" placeholder="<?php echo $this->lang->line("au"); ?> dd/mm/yyyy">
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-md-5 control-label"><?php echo $this->lang->line("numjournal"); ?></label>
                                    <div class="col-md-7 controls">
                                        <input value="<?php echo $numjournal ?>" class="validate[required,maxSize[64]]" type="text" id="journal_numjournal" placeholder="<?php echo $this->lang->line("numjournal"); ?>">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-md-5 control-label"><?php echo $this->lang->line("codejournal"); ?></label>
                                    <div class="col-md-7 controls">
                                        <input value="<?php echo $codejournal ?>" class="validate[required,maxSize[64]]" type="text" id="journal_codejournal" placeholder="<?php echo $this->lang->line("codejournal"); ?>">
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="col-md-4 control-label"> <?php echo $this->lang->line('option'); ?></label>
                                    <div class="col-md-7 controls">
                                        <select id="journal_option" placeholder="<?php echo $this->lang->line('tout'); ?>" class="validate[required] width-100">
                                            <option></option>
                                            <option <?php echo ($option == 'nonconfirmer') ? 'selected' : '' ?> value="nonconfirmer"><?php echo $this->lang->line('nonconfirm'); ?></option>
                                            <option <?php echo ($option == 'confirmer') ? 'selected' : '' ?> value="confirmer"><?php echo $this->lang->line('confirm'); ?></option>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-md-4 control-label"> <?php echo $this->lang->line('typejournal'); ?></label>
                                    <div class="col-md-7 controls">
                                        <select id="journal_typejournal" placeholder="<?php echo $this->lang->line('tout'); ?>" class="validate[required] width-100">
                                            <option></option>
                                            <option <?php echo ($typejournal == $this->lang->line('manuel')) ? 'selected' : '' ?> value="<?php echo $this->lang->line('manuel'); ?>"><?php echo $this->lang->line('manuel'); ?></option>
                                            <option <?php echo ($typejournal == $this->lang->line('assiste')) ? 'selected' : '' ?> value="<?php echo $this->lang->line('assiste'); ?>"><?php echo $this->lang->line('assiste'); ?></option>
                                            <option <?php echo ($typejournal == $this->lang->line('auto')) ? 'selected' : '' ?> value="<?php echo $this->lang->line('auto'); ?>"><?php echo $this->lang->line('auto'); ?></option>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-md-4 control-label"><?php echo $this->lang->line('typeop'); ?></label>
                                    <div class="col-md-7 controls">
                                        <select id="journal_typeop" placeholder="<?php echo $this->lang->line("typeop"); ?>" class="validate[required] width-100">
                                            <option></option>
                                            <?php $rsTypeop->getSelectOption("libelle", $typeop); ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-md-4 control-label"><?php echo $this->lang->line("numpiece"); ?></label>
                                    <div class="col-md-7 controls">
                                        <input value="<?php echo $numpiece ?>" class="validate[required,maxSize[64]]" type="text" id="journal_numpiece" placeholder="<?php echo $this->lang->line("numpiece"); ?>">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-md-4 control-label"><?php echo $this->lang->line("reference"); ?></label>
                                    <div class="col-md-7 controls">
                                        <input value="<?php echo $reference ?>" class="validate[required,maxSize[64]]" type="text" id="journal_reference" placeholder="<?php echo $this->lang->line("reference"); ?>">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="panel-footer ar">
                    <button onclick="journal_search()" type="button" class="btn btn-info"><i class="fa fa-search"></i> <?php echo $this->lang->line('search'); ?></button>
                </div>  
            </div>
        </div>
        <div class="panel widget light-widget panel-bd-top">
            <div class="panel-heading bordered">
                <h3 class="panel-title"> <span class="menu-icon">
                        <i class="fa fa-puzzle-piece"></i>
                    </span><?php echo $this->lang->line('listeexocompta'); ?></h3>
                <div class="vd_panel-menu">
                    <div  class="menu entypo-icon"  onclick="ajaxview('<?php echo base_url(); ?>comptabilite/ecriture_comptable')" > <i class="fa fa-refresh"></i> </div>
                    <div class="menu entypo-icon"> <i class="fa fa-minus"></i> </div>
                    <div  class="menu entypo-icon"> <i class="fa fa-times"></i> </div>
                </div>
            </div>
            <!-- Table -->
            <div class="table-responsive">
                <div class="width-100 text-right koriss-btn-action">
                    <div role="group" class="btn-group">
                        <button type="button" class="btn vd_btn vd_bg-yellow dropdown-toggle " data-toggle="dropdown"> <?php echo $this->lang->line('action'); ?> <i class="fa fa-caret-down prepend-icon"></i> </button>
                        <ul class="dropdown-menu pull-right" role="menu">
                            <li><a onclick="conf_confirm_journal()" href="javascript:"><i class="fa fa-thumbs-up"></i> <?php echo $this->lang->line('confirm'); ?></a></li>
                            <li class="divider"></li>
                            <li><a onclick="conf_delete_journal()" href="javascript:"><i class="fa fa-trash-o"></i> <?php echo $this->lang->line('delete'); ?></a></li>
                        </ul>
                    </div>
                    <div role="group" class="btn-group">
                        <button type="button" class="btn vd_btn vd_bg-blue dropdown-toggle " data-toggle="dropdown"> <?php echo $this->lang->line('newjournal'); ?> <i class="fa fa-caret-down prepend-icon"></i> </button>
                        <ul class="dropdown-menu" role="menu">
                            <li><a onclick="ajaxview('<?php echo base_url(); ?>comptabilite/ecriture_comptable_new')" href="javascript:"><i class="fa fa-puzzle-piece"></i> <?php echo $this->lang->line('manuel'); ?></a></li>
                            <li class="divider"></li>
                            <li class="disabled"><a href="javascript:"><i class="fa fa-magic"></i> <?php echo $this->lang->line('assiste'); ?></a></li>
                        </ul>
                    </div>
                </div>
                <table class="table table-hover" id="dt_ecriture_comptable">
                    <thead>
                        <tr>
                            <th class="ac"><input onchange="journal_checked_all(this)" type="checkbox"/></th>
                            <th>
                                <?php echo $this->lang->line('dateoperation'); ?>
                            </th>
                            <th>
                                <?php echo $this->lang->line('numjournal'); ?>
                            </th>
                            <th style="min-width:30%;">
                                <?php echo $this->lang->line('libelle'); ?>
                            </th>
                            <th>
                                <?php echo $this->lang->line('codejournal'); ?>
                            </th>
                            <th style="min-width:80px;" class="ar">
                                <?php echo $this->lang->line('montant'); ?>
                            </th>
                            <th style="max-width: 200px;" class="ac">
                                <?php echo $this->lang->line('action'); ?>
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if ($dataset) {
                            foreach ($dataset as $row) {
                                ?>
                                <tr>
                                    <td class="ac">
                                        <?php if ($row->isConfirmed) { ?>
                                            -
                                        <?php } else { ?>
                                            <input class="ck_journal" value="<?php echo $row->id ?>" name="journal[]" type="checkbox"/>
                                        <?php } ?>
                                    </td>
                                    <td><?php echo $row->dateOperation ?></td>
                                    <td><a href="javascript:" onclick="journal_get_fiche(<?php echo $row->id; ?>)"><?php echo $row->numjournal ?></a></td>
                                    <td><?php echo $row->libelle ?></td>
                                    <td><?php echo $row->code ?></td>
                                    <td class="ar"><?php echo gl_format_number($row->montant) ?></td>
                                    <td class="ac">
                                        <?php if ($row->isConfirmed) { ?>
                                            <button title="<?php echo $this->lang->line('detailjournal'); ?>" id="journal_btn_view_<?php echo $row->id ?>"  onclick="journal_view(<?php echo $row->id ?>)" type="button" class="btn btn-info btn-sm"><i class="fa fa-eye"></i></button>
                                        <?php } else { ?>
                                            <button title="<?php echo $this->lang->line('edit'); ?>" id="journal_btn_edit_<?php echo $row->id ?>"  onclick="journal_edit(<?php echo $row->id ?>)" type="button" class="btn btn-primary btn-sm"><i class="fa fa-pencil"></i></button>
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
<script type="text/javascript">
    jQuery(document).ready(function ($) {
        if (!skipreadyfunction) {
            var oTable = $("#dt_ecriture_comptable").dataTable({
                "language": {"url": "<?php echo base_url(); ?>assets/plugins/dataTables/language.<?php
                        echo $this->session->userdata('language');
                        ?>.js"},
                "iDisplayLength": 10,
                "aLengthMenu": [10, 25, 50, 100, 100000],
                "sPaginationType": "full_numbers",
                "order": [[0,"desc"]]
            });
        }

        $("#frm_journal_liste select").select2({allowClear: true});
        $(".datepicker").datepicker({
            language: '<?php echo $this->session->userdata('language'); ?>',
            format: 'dd/mm/yyyy',
            autoclose: true
        });
    });
    skipreadyfunction = true;
    
    function journal_get_fiche(id) {
        try {
            wait();
            $.ajax({
                type: "POST",
                url: "<?php echo base_url() ?>comptabilite/ecriture_comptable_fiche_imputation",
                data: {
                    id: id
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

    function journal_checked_all(me) {
        var oTable = $("#dt_ecriture_comptable").DataTable();
        if ($(me).is(':checked')) {
            $(oTable.rows().nodes()).find('.ck_journal').each(function () {
                $(this).prop('checked', true);
            });
        } else {
            $(oTable.rows().nodes()).find('.ck_journal').each(function () {
                $(this).prop('checked', false);
            });
        }
    }

    function conf_delete_journal() {
        confirmbox('ecriture_comptable_delete()');
    }

    function ecriture_comptable_delete() {
        try {
            var frm_ = $("#frm_journal_liste");
            var _data = new FormData(frm_[0]);
            $.ajax({
                url: "<?php echo base_url(); ?>comptabilite/ecriture_comptable_delete",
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
    
    function conf_confirm_journal() {
        confirmbox('ecriture_comptable_confirm()');
    }

    function ecriture_comptable_confirm() {
        try {
            var frm_ = $("#frm_journal_liste");
            var _data = new FormData(frm_[0]);
            $.ajax({
                url: "<?php echo base_url(); ?>comptabilite/ecriture_comptable_confirm",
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

    function journal_search() {
        var para = "search=1&exercice=" + $('#journal_exercice').val()
                + "&dd=" + $('#journal_startdate').val()
                + "&df=" + $('#journal_enddate').val()
                + "&numjournal=" + $('#journal_numjournal').val()
                + "&codejournal=" + $('#journal_codejournal').val()
                + "&typeop=" + $('#journal_typeop').val()
                + "&numpiece=" + $('#journal_numpiece').val()
                + "&reference=" + $('#journal_reference').val()
                + "&typejournal=" + $('#journal_typejournal').val()
                + "&option=" + $('#journal_option').val();
        ajaxview("<?php echo base_url(); ?>comptabilite/ecriture_comptable", null, para);
    }
    
    function journal_edit(id){
        ajaxview("<?php echo base_url(); ?>comptabilite/ecriture_comptable_edit", null, "id=" + id);
    }
    
    function journal_view(id) {
        ajaxview("<?php echo base_url(); ?>comptabilite/ecriture_comptable_view", null, "id=" + id);
    }
</script>

