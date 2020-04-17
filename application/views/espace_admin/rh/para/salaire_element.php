<div class="vd_head-section clearfix"><!-- header start -->
    <div class="vd_panel-header">
        <ul class="breadcrumb">
            <li><a href="javascript:" onclick="ajaxview('<?php echo base_url(); ?>resourcehumaine/home')"><span class="fa fa-home"></span> <?php echo $this->lang->line('HR'); ?></a> </li>
            <li><a href="javascript:" onclick=""><span class="fa fa-tasks"></span> <?php echo $this->lang->line('gestionstaff'); ?></a> </li>
            <li class="active"><span class="fa fa-play"></span>  <?php echo $this->lang->line('elementsalaire'); ?></li>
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
        <i class="fa fa-bars"></i> <?php echo $this->lang->line('elementsalaire'); ?>
    </h1>
    <!-- Table -->
    <div class="panel widget light-widget panel-bd-top">
        <div class="panel-heading bordered">
            <h3 class="panel-title"> <span class="menu-icon"> 
                    <i class="fa fa-puzzle-piece"></i> 
                </span><?php echo $this->lang->line('list_element_salaire'); ?></h3>
            <div class="vd_panel-menu">
                <div  class="menu entypo-icon"  onclick="ajaxview('<?php echo base_url(); ?>resourcehumaine/element_salaire')" > <i class="fa fa-refresh"></i> </div>
                <div onclick="minimize(this)" data-redirect-link="<?php echo base_url(); ?>resourcehumaine/home" data-window-type="flatdiv" data-title="<?php echo $this->lang->line('elementsalaire'); ?>" class="menu entypo-icon"> <i class="fa fa-minus"></i> </div>
                <div  data-redirect-link="<?php echo base_url(); ?>resourcehumaine/home" onclick="closewindow(this)" class="menu entypo-icon"> <i class="fa fa-times"></i> </div>
            </div>
        </div>
        <table class="table table-hover" id="elementsalaire_rec_datatable">
            <div class="width-100 text-right koriss-btn-action">
                <button  onclick="element_salaire_setting()" class="btn btn-sm btn-primary"> <i class="fa fa-gear"></i> <?php echo $this->lang->line('config'); ?></button>
                <button  onclick="addnewrecord()" class="btn btn-sm btn-primary"> <i class="fa fa-plus-square"></i> <?php echo $this->lang->line('newelementsalaire'); ?></button>
            </div>
            <thead>
                <tr>
                    <th class="ac">
                        #
                    </th>
                    <th>
                        <?php echo $this->lang->line('description'); ?>
                    </th>
                    <th>
                        <?php echo $this->lang->line('type'); ?>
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
                                <?php echo $row->description; ?>
                            </td>
                            <td>
                                <?php echo ($row->type < 0) ? $this->lang->line('retenumoin') : $this->lang->line('revenuplus');
                                ;
                                ?>
                            </td>
                            <td class="ac">
                                <button class='btn btn-xs btn-primary' 
                                        title="<?php echo $this->lang->line('edit'); ?>" 
                                        data-code="<?php echo $row->id; ?>"  
                                        data-desc="<?php echo $row->description; ?>" 
                                        data-type="<?php echo $row->type; ?>" 
                                        id="ed012-<?php echo $row->id; ?>"
                                        onclick='editrecord(this)'> 
                                    <i class='fa fa-pencil'></i> 
                                </button>

                                <button data-code ="<?php echo $row->id; ?>" 
                                        title="<?php echo $this->lang->line('delete'); ?>" 
                                        class='btn btn-xs btn-danger' id="del09-<?php echo $row->id; ?>" 
                                        onclick='confdel_record_elementsalaire(this)'> 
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

    <div class="panel-footer ar">

    </div>
</div> <!-- Main content end -->
<script type="text/javascript">
    jQuery(document).ready(function ($) {
        if (!skipreadyfunction) {
            var oTable = $("#elementsalaire_rec_datatable").dataTable({
                "language": {"url": "<?php echo base_url(); ?>assets/plugins/dataTables/language.<?php
                echo $this->session->userdata('language');
                ;
                ?>.js"},
                "iDisplayLength": 10,
                "aLengthMenu": [10, 25, 50, 100],
                "sPaginationType": "full_numbers", "aoColumns":
                        [
                            null,
                            null,
                            null,
                            {"bSortable": false}
                        ]
            });

        }
    });
    skipreadyfunction = true;


    function editrecord(me) {
        var code = $(me).attr("data-code");
        var desc = $(me).attr("data-desc");
        var type = $(me).attr("data-type");

        var param = "code=" + code + "&desc=" + desc + "&type=" + type;
        $("#elementsalaire_rec_datatable").attr("currentEdit", $(me).attr("id"));
        ajaxpopupform("<?php echo base_url(); ?>resourcehumaine/element_salaire_edit", false, false, "me", param);

    }

    function addnewrecord() {
        ajaxpopupform("<?php echo base_url(); ?>resourcehumaine/element_salaire_new", false, false, "me");
    }

    function confdel_record_elementsalaire(me) {
        confirmbox("del_record_elementsalaire('" + $(me).attr("id") + "')", "<?php echo $this->lang->line('jsconfdeletemsg'); ?>");
    }

    function del_record_elementsalaire(meID) {
        var code = $("#" + meID).attr("data-code");

        try {
            $.ajax({
                type: "POST",
                url: "<?php echo base_url() ?>resourcehumaine/delete_elemet_salaire",
                data: {
                    code: code
                },
                success: function (data) {
                    result = isjson(data);
                    if (result && $.trim(result.status) == "success") {

                        notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");

                        var oTable = $("#elementsalaire_rec_datatable").DataTable();
                        oTable.row($("#" + meID).parent().parent())
                                .remove()
                                .draw();
                    } else {
                        notify("<?php echo $this->lang->line('jsserverencountererror'); ?>", null, "warning");
                    }
                }
            });
        } catch (err) {

        }

    }

    function element_salaire_setting() {
        ajaxpopupform("<?php echo base_url(); ?>resourcehumaine/element_salaire_setting", false, false, "me");
    }

</script>

