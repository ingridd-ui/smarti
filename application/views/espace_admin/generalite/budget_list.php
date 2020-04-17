<div class="vd_head-section clearfix"><!-- header start -->
    <div class="vd_panel-header">
        <ul class="breadcrumb">
            <li><a href="javascript:"><span class="fa fa-home"></span> <?php echo $this->lang->line('generalite'); ?></a> </li>
            <li class="active"><span class="fa fa-play"></span>  <?php echo $this->lang->line('budget'); ?></li>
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
        <i class="fa fa-bars"></i> <?php echo $this->lang->line('budget'); ?>
    </h1>
    <div class="panel widget light-widget panel-bd-top">
        <div class="panel-heading bordered">
           <h3 class="panel-title"><i class="fa fa-wrench"></i> <?php echo $this->lang->line('searchparameter'); ?></h3>
            <div class="vd_panel-menu">
                <div class="menu entypo-icon" onclick="min_max(this)" > <i class="fa fa-chevron-down"></i> </div>
            </div>
        </div>
        <div class="panel-body" style="display: block; padding: 10px 0 0;">
            <div  class="tab-content mgbt-xs-20">
                <div id="tab_para" class="tab-pane active">
                    <form id="frm_chetl" role="form" action="#" class="form-horizontal">
                        <div style="margin-top: 20px;" class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="col-sm-4 control-label"><?php echo $this->lang->line("anneescholaire"); ?></label>
                                    <div class="col-sm-8 controls">
                                        <select id="para_anneescholaire" placeholder="<?php echo $this->lang->line("anneescholaire"); ?>" class="validate[required] width-100">
                                            <?php $rsYear->getSelectOption("year") ?>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            <div class="panel-footer ar">
                <button onclick="budget_search()" type="button" class="btn btn-info"><i class="fa fa-search"></i> <?php echo $this->lang->line('search'); ?></button>
            </div>  
        </div>
    </div>
    <div class="panel widget light-widget panel-bd-top">
        <div class="panel-heading bordered">
            <h3 class="panel-title"> <span class="menu-icon">
                    <i class="fa fa-puzzle-piece"></i>
                </span><?php echo $this->lang->line('budetlist'); ?></h3>
            <div class="vd_panel-menu">
                <div  class="menu entypo-icon"  onclick="ajaxview('<?php echo base_url(); ?>generalite/budgetlist')" > <i class="fa fa-refresh"></i> </div>
                <div class="menu entypo-icon forbiden"> <i class="fa fa-minus"></i> </div>
                <div class="menu entypo-icon forbiden"> <i class="fa fa-times"></i> </div>
            </div>
        </div>
        <div class="table-responsive">
            <div class="width-100 text-right koriss-btn-action">
                <button type="button" id="btn_para_new_record_01" onclick="addnewrecord(this)" class="btn btn-primary "> <i class="fa fa-plus-square"></i> <?php echo $this->lang->line('addbudgetline'); ?></button>
            </div>
            <?php
                if($displaymode =='pdf'){
            ?>
            <div id="report_engine_displayer" class="width-100 ks-rpt-contenair">
            <object style='width: 100%; height: 100%;' data='<?php echo $url ?>' type='application/pdf'> <p>Not found</p></object> 
            </div>
            <?php
                } else {
            ?>
            <table  role-deleting-ref="" id="budget_rec_datatable"class="table table-hover table-scrollable">
                <thead>
                    <tr>
                        <th class="ac" style="width:10%">#</th>
                        <th><?php echo $this->lang->line('categoriebudget'); ?></th>
                        <th><?php echo $this->lang->line('income'); ?></th>
                        <th><?php echo $this->lang->line('expense'); ?></th>
                        <th class="ac" style="width:17%;"><?php echo $this->lang->line('action'); ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $i = 0;
                    $idAnneescholaire = 0;
                    $totalRevenu = $totalDepense = 0;
                    if ($budget) {
                        foreach ($budget as $row) {
                            $idAnneescholaire = $row->idAnnee;
                            $totalRevenu += ($row->type > 0) ? $row->amount : 0;
                            $totalDepense += ($row->type < 0) ? $row->amount : 0;
                            ?>
                            <tr>
                                <td class="ac"><?php echo ++$i; ?></td>
                                <td><?php echo $row->description; ?></td>
                                <td><?php echo ($row->type > 0) ? gl_format_number($row->amount) : "-"; ?></td>
                                <td><?php echo ($row->type < 0) ? gl_format_number($row->amount) : "-"; ?></td>
                                <td class="ac">
                                    <a title="<?php echo $this->lang->line('edit'); ?>" data-amt="<?php echo $row->amount; ?>" class="btn btn-primary btn-xs" data-idCateg="<?php echo $row->idCategory; ?>"  data-targetcode="<?php echo $row->id; ?>" id="editbudet_<?php echo $row->id; ?>" onclick="editrecord(this)"><i class="fa fa-pencil "></i></a>
                                    &nbsp;<a title="<?php echo $this->lang->line('delete'); ?>" class="btn btn-danger btn-xs" id="del_bud_<?php echo $row->id; ?>" data-targetcode ="<?php echo $row->id; ?>" onclick="confdel_record(this)"><i class="fa fa-trash-o"></i></a>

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

        <input type="hidden" id="targetyear" value="<?php echo $currentYear; ?>" />
        <div class="panel widget light-widget panel-bd-top">
            <div class="panel-body" style="margin:0; padding: 10px 0 0 0;">
                <div style="margin:0; padding: 0;" class="row">
                    <div class="col-md-5 col-md-offset-7 no-padding">
                        <table id="vente_table_amt" style="margin:0;" class="table-condensed table">
                            <tbody>
                                <tr id="montanttotal_row">
                                    <td style="vertical-align:middle;"><?php echo $this->lang->line('totalrevenu'); ?></td>
                                    <td>
                                        <input value="<?php echo gl_format_number($totalRevenu) ?>" type="text" class="form-control width-100 ar" placeholder="0.00" disabled="" id="etatcmd_montant_total">
                                    </td>
                                </tr>
                                <tr id="montanttotal_row">
                                    <td style="vertical-align:middle;"><?php echo $this->lang->line('totaldepense'); ?></td>
                                    <td>
                                        <input value="<?php echo gl_format_number($totalDepense) ?>" type="text" class="form-control width-100 ar" placeholder="0.00" disabled="" id="etatcmd_montant_total">
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="panel-footer ar">
            <button type="button" id="btn_para_new_record_0"  onclick="budget_setting(this)" class="btn btn-primary"> <i class="fa fa-gear"></i> <?php echo $this->lang->line('setting'); ?></button>
            <button style="margin-left:10px;" type="button"   onclick="add_new_categ_budget(this)" class="btn btn-info"> <i class="fa fa-plus-square"></i> <?php echo $this->lang->line('newcateg'); ?></button>

        </div>
    </div> <!-- Main content end -->

</div>
<script type="text/javascript">
    jQuery(document).ready(function ($) {
        if (!skipreadyfunction) {
            $('#para_anneescholaire').select2();
            var oTable = $("#budget_rec_datatable").dataTable({
                "language": {"url": "<?php echo base_url(); ?>assets/plugins/dataTables/language.<?php
                    echo $this->session->userdata('language');
                    ;
                    ?>.js"},
                "iDisplayLength": 5,
                "aLengthMenu": [5, 10, 25, 50, 100],
                "sPaginationType": "full_numbers", "aoColumns":
                        [
                            null,
                            null,
                            null,
                            null,
                            {"bSortable": false}
                        ]
            });
        }


    });
    skipreadyfunction = true;
    
    function budget_search() {
        var para = "search=1&annee=" + $('#para_anneescholaire').val() ;
        ajaxview("<?php echo base_url(); ?>generalite/budgetlist", null, para);
    }

    function add_new_categ_budget() {
        ajaxpopupform("<?php echo base_url(); ?>generalite/categoryBudgetnew", false, false, "me");
    }


    function editrecord(me) {
        var code = $(me).attr("data-targetcode");
        var categ = $(me).attr("data-idCateg");
        var amt = $(me).attr("data-amt");
        var targetyear = $("#targetyear").val();

        var param = "code=" + code + "&idCateg=" + categ + "&amt=" + amt + "&targetyear=" + targetyear;
        $("#budget_rec_datatable").attr("currentEdit", $(me).attr("id"));
        ajaxpopupform("<?php echo base_url(); ?>generalite/budgetedit", false, false, "me", param)

    }

    function budget_setting(me) {
        var param = "targetyear=" + $("#targetyear").val();
        ajaxpopupform("<?php echo base_url(); ?>generalite/budget_setting", false, false, "me", param);
    }
    function addnewrecord() {
        var param = "targetyear=" + $("#targetyear").val();
        ajaxpopupform("<?php echo base_url(); ?>generalite/bugetnew", false, false, "me", param);
    }

    function confdel_record(me) {
        confirmbox("del_record('" + $(me).attr("id") + "')");
    }

    function del_record(meID) {
        try {
            wait();
            $.ajax({
                type: "POST",
                url: "<?php echo base_url() ?>generalite/delete_budget",
                data: {
                    targetcode: $("#" + meID).attr("data-targetcode")
                },
                success: function (data) {
                    result = isjson(data);
                    unwait();
                    if (result && result.status == "success") {
                        $("#btn_para_new_record_01").attr("data-totalrecord", $("#btn_para_new_record_01").attr("data-totalrecord") * 1 - 1)
                        var oTable = $("#budget_rec_datatable").DataTable();
                        oTable.row($("#" + meID).parent().parent())
                                .remove()
                                .draw();

                        notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");
                    } else {
                        notify("<?php echo $this->lang->line('jsserverencountererror'); ?>", null, "warning");
                    }
                }
            });
        } catch (err) {

        }

    }
</script>

