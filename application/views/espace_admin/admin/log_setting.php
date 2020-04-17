<div class="vd_head-section clearfix"><!-- header start -->
    <div class="vd_panel-header">
        <ul class="breadcrumb">
            <li><a href="javascript:" onclick="ajaxview('<?php echo base_url(); ?>administration/admin_home')"><span class="fa fa-home"></span> <?php echo $this->lang->line('ADMIN'); ?></a> </li>
            <li class="active"><?php echo $this->lang->line('logsetting'); ?></li>
        </ul>

        <div class="vd_panel-menu hidden-sm hidden-xs" data-intro="<strong>Expand Control</strong><br/>To expand content page horizontally, vertically, or Both. If you just need one button just simply remove the other button code." data-step=5  data-position="left">
            <div data-action="remove-navbar" onclick="koriss_removeNavbar()" data-original-title="Remove Navigation Bar Toggle" data-toggle="tooltip" data-placement="bottom" class="remove-navbar-button menu"> <i class="fa fa-arrows-h"></i> </div>
            <div data-action="remove-header" onclick="koriss_removeHeader()" data-original-title="Remove Top Menu Toggle" data-toggle="tooltip" data-placement="bottom" class="remove-header-button menu"> <i class="fa fa-arrows-v"></i> </div>
            <div data-action="fullscreen" onclick="koriss_fullscreen()" data-original-title="Remove Navigation Bar and Top Menu Toggle" data-toggle="tooltip" data-placement="bottom" class="fullscreen-button menu"> <i class="glyphicon glyphicon-fullscreen"></i> </div>
        </div>
    </div>
</div><!-- header end -->

<div class="vd_content-section clearfix table-responsive"> <!-- Main content start -->
    <table id="log_activty_list" class="table table-hover">
        <thead>
        <th>#</th>
        <th><?php echo $this->lang->line('module'); ?></th>
        <th><?php echo $this->lang->line('activity'); ?></th>
        <th class="ac"><?php echo $this->lang->line('activercontrol'); ?></th>
        </thead>
        <tbody>
            <?php
            $n = 1;
            if ($activities) {

                foreach ($activities as $row) {
                    $chec = "";
                    if ($logactivity->numberRecord) {
                        if (sizeof($logactivity->findRecords("idLogactivity", $row->activityId)) > 0) {
                            $chec = "checked='checked'";
                        }
                    }
                    ?>


                    <tr>
                        <td><?php echo $n++; ?></td>
                        <td><?php echo $this->lang->line($row->moduleCode); ?></td>
                        <td><?php echo $this->lang->line($row->activityCode); ?></td>
                        <td class="ac">
                            <input data-on-text="<?php echo $this->lang->line('yes'); ?>"  
                                   data-off-text=" <?php echo $this->lang->line('no'); ?>" 
                                   name="switcher" type="checkbox" 
                                   data-wrapper-class="success"
                                   data-value ="<?php echo $row->activityId; ?>"
                                   data-size="mini" data-rel="switch"
                                   id="rght09-<?php echo $row->activityId; ?>"
                                   <?php echo $chec; ?>
                                   />
                        </td>
                    </tr>
                    <?php
                }
            }
            ?>
        </tbody>
    </table>


    <div class="myfooter ar">
        <button onclick="confsaveSessionsetting()" class="btn btn-sm btn-primary"><?php echo $this->lang->line("save"); ?></button>
    </div>
</div> <!-- Main content end -->

<script type="text/javascript">
    jQuery(document).ready(function ($) {
        var roleTable = $("#log_activty_list").dataTable({
            "language": {"url": "<?php echo base_url(); ?>assets/plugins/dataTables/language.<?php echo $this->session->userdata('language'); ?>.js"},
            "iDisplayLength": 15,
            "aLengthMenu": [5, 10, 15, 20, 25, 50, 75, 100, 200],
            "sPaginationType": "full_numbers", "aoColumns": [
                null,
                null,
                null,
                {"bSortable": false}
            ]
        });

    });
    $("[name='switcher']").bootstrapSwitch();



    function confsaveSessionsetting() {
        confirmbox("saveSessionsetting()");
    }
    function saveSessionsetting() {
        try {
            var rights = '{"rs":[', firstime = true;
            var oTable = $("#log_activty_list").DataTable();
            $(oTable.rows().nodes()).find(':checkbox').each(function () {
                if ($(this).is(':checked')) {
                    var str = '';
                    if (firstime) {
                        firstime = false;
                        str = ''
                    } else {
                        firstime = false;
                        str = ','
                    }
                    var code = $(this).attr("data-value");
                    rights += str + '{"code":"' + code + '"}';
                }

            });
            rights += ']}';

            $.ajax({
                type: "POST",
                url: "<?php echo base_url() ?>administration/savelogsetting",
                data: {
                    rights: rights
                },
                success: function (data) {
                    result = isjson(data);
                    if (result && result.status == "success") {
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

