<div class="vd_head-section clearfix"><!-- header start -->
    <div class="vd_panel-header">
        <ul class="breadcrumb">
            <li><a href="javascript:" onclick="ajaxview('<?php echo base_url(); ?>resultatscholaire/home')"><span class="fa fa-home"></span> <?php echo $this->lang->line('RESSCHOLA'); ?></a> </li>
            <li><a href="javascript:" onclick=""><span class="fa fa-tasks"></span> <?php echo $this->lang->line('parameter'); ?></a> </li>
            <li class="active"><span class="fa fa-play"></span>  <?php echo $this->lang->line('gestionmention'); ?></li>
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
        <i class="fa fa-bars"></i> <?php echo $this->lang->line('gestionmention'); ?>
    </h1>
    <div class="panel widget light-widget panel-bd-top">
        <div class="panel-heading bordered">
            <h3 class="panel-title"> <span class="menu-icon"> 
                    <i class="fa fa-puzzle-piece"></i> 
                </span><?php echo $this->lang->line('listemention'); ?></h3>
            <div class="vd_panel-menu">
                <div  class="menu entypo-icon"  onclick="ajaxview('<?php echo base_url(); ?>resultatscholaire/gestion_mention_list')" > <i class="fa fa-refresh"></i> </div>
                <div class="menu entypo-icon forbiden"> <i class="fa fa-minus"></i> </div>
                <div  class="menu entypo-icon forbiden"> <i class="fa fa-times"></i> </div>
            </div>
        </div>
        <div class="table-responsive">
            <div class="width-100 text-right koriss-btn-action">
        <button onclick="mention_add_new()" class="btn btn-sm btn-primary"> <i class="fa fa-plus-square"></i> <?php echo $this->lang->line('newmention'); ?></button>
            </div>
            <!-- Table -->
            <table class="table table-hover" id="dt_mention_list">
                <thead>
                    <tr>
                        <th class="ac">
                            #
                        </th>
                        <th>
                            <?php echo $this->lang->line('libelle'); ?>
                        </th>
                        <th class="ac">
                            <?php echo $this->lang->line('notemini'); ?>
                        </th>
                        <th class="ac">
                            <?php echo $this->lang->line('notemax'); ?>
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
                                    <?php echo $row->libelle; ?>
                                </td>
                                <td class="ac">
                                    <?php echo $row->noteMini; ?>
                                </td>
                                <td class="ac">
                                    <?php echo $row->noteMax; ?>
                                </td>
                                <td class="ac">
                                    <button class='btn btn-xs btn-primary' 
                                            data-id ="<?php echo $row->id; ?>" 
                                            title="<?php echo $this->lang->line('edit'); ?>" 
                                            id="edit_mention_<?php echo $row->id; ?>"
                                            onclick='mention_edit(this)'> 
                                        <i class='fa fa-pencil'></i> 
                                    </button>
                                    <button data-id ="<?php echo $row->id; ?>" 
                                            title="<?php echo $this->lang->line('delete'); ?>" 
                                            class='btn btn-xs btn-danger' 
                                            id="del_mention_<?php echo $row->id; ?>" 
                                            onclick='mention_conf_delete(this)'> 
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
            var oTable = $("#dt_mention_list").dataTable({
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


    function mention_edit(me) {
        var id = $(me).attr("data-id");
        var param = "id=" + id;
        ajaxpopupform("<?php echo base_url(); ?>resultatscholaire/gestion_mention_edit", false, false, "me", param);
    }

    function mention_add_new() {
        ajaxpopupform("<?php echo base_url(); ?>resultatscholaire/gestion_mention_new", false, false, "me");
    }

    function mention_conf_delete(me) {
        confirmbox("mention_delete('" + $(me).attr("id") + "')", "<?php echo $this->lang->line('jsconfdeletemsg'); ?>");
    }

    function mention_delete(meID) {
        var id = $("#" + meID).attr("data-id");
        try {
            $.ajax({
                type: "POST",
                url: "<?php echo base_url() ?>resultatscholaire/gestion_mention_delete",
                data: {
                    id: id
                },
                success: function (data) {
                    result = isjson(data);
                    if (result && $.trim(result.status) == "success") {
                        var oTable = $("#dt_mention_list").DataTable();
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

