<div class="vd_head-section clearfix"><!-- header start -->
    <div class="vd_panel-header">
        <ul class="breadcrumb">
            <li><a href="javascript:" onclick="ajaxview('<?php echo base_url(); ?>resourcehumaine/home')"><span class="fa fa-home"></span> <?php echo $this->lang->line('HR'); ?></a> </li>
            <li><a href="javascript:" onclick=""><span class="fa fa-tasks"></span> <?php echo $this->lang->line('gestionstaff'); ?></a> </li>
            <li class="active"><span class="fa fa-play"></span>  <?php echo $this->lang->line('pret'); ?></li>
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
        <i class="fa fa-bars"></i> <?php echo $this->lang->line('pret'); ?>
    </h1>
    <div class="panel widget light-widget panel-bd-top">
        <div class="panel-heading bordered">
            <h3 class="panel-title"> <span class="menu-icon"> 
                    <i class="fa fa-puzzle-piece"></i> 
                </span><?php echo $this->lang->line('listepret'); ?></h3>
            <div class="vd_panel-menu">
                <div  class="menu entypo-icon"  onclick="ajaxview('<?php echo base_url(); ?>resourcehumaine/personnelle_pret')" > <i class="fa fa-refresh"></i> </div>
                <div class="menu entypo-icon forbiden"> <i class="fa fa-minus"></i> </div>
                <div class="menu entypo-icon forbiden"> <i class="fa fa-times"></i> </div>
            </div>
        </div>
        <div class="table-responsive">
            <div class="width-100 text-right koriss-btn-action">
                <button id="btn_para_new_record_01" onclick="pret_addnewrecord()" class="btn btn-sm btn-primary"> <i class="fa fa-plus-square"></i> <?php echo $this->lang->line('newpret'); ?></button>
            </div>
            <table class="table table-hover" id="staff_rec_datatable">
                <thead>
                    <tr>
                        <th class="ac" style="max-width:30px;">#</th>
                        <th><?php echo $this->lang->line('firstname') . " & " . $this->lang->line('lastname'); ?></th>
                        <th>
                            <?php echo $this->lang->line('datepret'); ?>
                        </th>
                        <th class="ar">
                            <?php echo $this->lang->line('montantpret'); ?>
                        </th>
                        <th class="ac">
                            <?php echo $this->lang->line('nbreechance'); ?>
                        </th>
                        <th class="ar">
                            <?php echo $this->lang->line('mensualite'); ?>
                        </th>
                        <th class="ar">
                            <?php echo $this->lang->line('montrestdu'); ?>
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
                                    <?php echo $row->nompren; ?>
                                </td>
                                <td>
                                    <?php echo gl_format_date($row->datePret); ?>
                                </td>
                                <td class="ar">
                                    <?php echo gl_format_number($row->montant); ?>
                                </td>
                                <td class="ac">
                                    <?php echo $row->montant/$row->mensualite; ?>
                                </td>
                                <td class="ar">
                                    <?php echo gl_format_number($row->mensualite); ?>
                                </td>
                                <td class="ar">
                                    <?php echo gl_format_number($row->montantDue); ?>
                                </td>
                                <td class="ac">
                                    <button class='btn btn-xs btn-success' 
                                            data-code ="<?php echo $row->id; ?>"
                                            title="<?php echo $this->lang->line('confirm'); ?>" 
                                            id="pret_emp_conf_<?php echo $row->id; ?>"
                                            onclick='confconf_pret_employe(this)'> 
                                        <i class='fa fa-thumbs-up'></i> 
                                    </button>
                                    <button class='btn btn-xs btn-primary' 
                                            data-id ="<?php echo $row->id; ?>"
                                            title="<?php echo $this->lang->line('edit'); ?>" 
                                            id="pret_emp_edit<?php echo $row->id; ?>"
                                            onclick='edit_pret_employe(this)'> 
                                        <i class='fa fa-pencil'></i> 
                                    </button>
                                    <button data-code ="<?php echo $row->id; ?>" 
                                            title="<?php echo $this->lang->line('delete'); ?>" 
                                            class='btn btn-xs btn-danger' id="pret_emp_del_<?php echo $row->id; ?>" 
                                            onclick='confdel_pret_employe(this)'> 
                                        <i class='fa fa-trash-o'></i> 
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
            var oTable = $("#staff_rec_datatable").dataTable({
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


    function edit_pret_employe(me) {
        var param = "id=" + $(me).attr("data-id");
        ajaxpopupform("<?php echo base_url(); ?>resourcehumaine/personnelle_pret_edit", false, false, "lg", param);

    }

    function pret_addnewrecord() {
        ajaxpopupform("<?php echo base_url(); ?>resourcehumaine/personnelle_pret_new", false, false, "lg");
    }

    function confdel_pret_employe(me) {
        confirmbox("del_pret_employe('" + $(me).attr("id") + "')");
    }

    function del_pret_employe(meID) {
        var code = $("#" + meID).attr("data-code");
        try {
            wait();
            $.ajax({
                type: "POST",
                url: "<?php echo base_url() ?>resourcehumaine/personnelle_pret_delete",
                data: {
                    id: code
                },
                success: function (data) {
                    unwait();
                    result = isjson(data);
                    if (result && $.trim(result.status) == "success") {
                        var oTable = $("#staff_rec_datatable").DataTable();
                        oTable.row($("#" + meID).parents('tr'))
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
    
    function confconf_pret_employe(me) {
        confirmbox("conf_pret_employe('" + $(me).attr("id") + "')");
    }

    function conf_pret_employe(meID) {
        var code = $("#" + meID).attr("data-code");
        try {
            wait();
            $.ajax({
                type: "POST",
                url: "<?php echo base_url() ?>resourcehumaine/personnelle_pret_confirm",
                data: {
                    id: code
                },
                success: function (data) {
                    unwait();
                    result = isjson(data);
                    if (result && $.trim(result.status) == "success") {
                        var oTable = $("#staff_rec_datatable").DataTable();
                        oTable.row($("#" + meID).parents('tr'))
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

