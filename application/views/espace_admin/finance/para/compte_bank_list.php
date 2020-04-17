<div class="vd_head-section clearfix"><!-- header start -->
    <div class="vd_panel-header">
        <ul class="breadcrumb">
            <li><a href="javascript:" onclick="ajaxview('<?php echo base_url(); ?>finance/home')"><span class="fa fa-home"></span> <?php echo $this->lang->line('finance'); ?></a> </li>
            <li><a href="javascript:" onclick=""><span class="fa fa-tasks"></span> <?php echo $this->lang->line('parameter'); ?></a> </li>
            <li class="active"><span class="fa fa-play"></span>  <?php echo $this->lang->line('comptebank'); ?></li>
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
        <i class="fa fa-bars"></i> <?php echo $this->lang->line('comptebank'); ?>
    </h1>
    <div class="panel widget light-widget panel-bd-top">
        <div class="panel-heading bordered">
            <h3 class="panel-title"> <span class="menu-icon"> 
                    <i class="fa fa-puzzle-piece"></i> 
                </span><?php echo $this->lang->line('comptebanklist'); ?></h3>
            <div class="vd_panel-menu">
                <div  class="menu entypo-icon"  onclick="ajaxview('<?php echo base_url(); ?>finance/compte_bank_list')" > <i class="fa fa-refresh"></i> </div>
                <div class="menu entypo-icon"> <i class="fa fa-minus"></i> </div>
                <div class="menu entypo-icon"> <i class="fa fa-times"></i> </div>
            </div>
        </div>
        <!-- Table -->
        <div class="table-responsive">
            <div class="width-100 text-right koriss-btn-action">
                <button id="btn_para_new_record_01" onclick="addnewrecord()" class="btn btn-sm btn-primary"> <i class="fa fa-plus-square"></i> <?php echo $this->lang->line('new'); ?></button>
            </div>
            <table class="table table-hover" id="comptebank_rec_datatable">
                <thead>
                    <tr>
                        <th class="ac">
                            #
                        </th>
                        <th>
                            <?php echo $this->lang->line('bank'); ?>
                        </th>
                        <th>
                            <?php echo $this->lang->line('numcompte'); ?>
                        </th>
                        <th class="ar">
                            <?php echo $this->lang->line('soldeinitiale'); ?>
                        </th>
                        <th class="ar">
                            <?php echo $this->lang->line('soldeactuel'); ?>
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
                                <td class="ac"><?php echo ++$n; ?></td>
                                <td>
                                    <?php echo $row->bank; ?>
                                </td>
                                <td>
                                    <?php echo $row->compteNumber; ?>
                                </td>
                                <td class="ar">
                                    <?php echo gl_format_number($row->soldeInitiale); ?>
                                </td>
                                <td class="ar">
                                    <?php echo gl_format_number($row->solde); ?>
                                </td>
                                <td class="ac">
                                    <button class='btn btn-xs btn-primary' 
                                            title="<?php echo $this->lang->line('edit'); ?>" 
                                            data-targetcode ="<?php echo $row->id; ?>"
                                            id="edt_bank_<?php echo $row->id; ?>"
                                            onclick='edit_cmpte_bank(this)'> 
                                        <i class='fa fa-pencil'></i> 
                                    </button>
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

    <div class="panel-footer ar">
    </div>
</div> <!-- Main content end -->
<script type="text/javascript">
    jQuery(document).ready(function ($) {
        if (!skipreadyfunction) {
            var oTable = $("#comptebank_rec_datatable").dataTable({
                "language": {"url": "<?php echo base_url(); ?>assets/plugins/dataTables/language.<?php
                    echo $this->session->userdata('language');
                    ;
                    ?>.js"},
                "iDisplayLength": 10,
                "aLengthMenu": [10, 25, 50, 100],
                "sPaginationType": "full_numbers"
            });

        }
    });
    skipreadyfunction = true;


    function edit_cmpte_bank(me) {
        var param = "targetcode=" + $(me).attr("data-targetcode");
        ajaxpopupform("<?php echo base_url(); ?>finance/compte_bank_edit", false, false, "me", param);

    }

    function addnewrecord() {
        ajaxpopupform("<?php echo base_url(); ?>finance/compte_bank_new", false, false, "me");
    }

    function confdel_record_cptebank(me) {
        confirmbox("del_record_bank('" + $(me).attr("id") + "')", "<?php echo $this->lang->line('jsconfdeletemsg'); ?>");
    }

    function del_record_bank(meID) {
        var code = $("#" + meID).attr("data-code");

        try {
            $.ajax({
                type: "POST",
                url: "<?php echo base_url() ?>finance/delete_comptebank",
                data: {
                    code: code
                },
                success: function (data) {
                    result = isjson(data);
                    if (result && $.trim(result.status) == "success") {
                        $("#btn_para_new_record_01").attr("data-totalrecord", $("#btn_para_new_record_01").attr("data-totalrecord") * 1 - 1)
                        var oTable = $("#comptebank_rec_datatable").DataTable();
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

