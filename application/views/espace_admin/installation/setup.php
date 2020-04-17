<?php header('Content-Type: text/html; chart-set=utf-8'); ?>
<!DOCTYPE html>
<html>
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
        <title>GESCO</title>
        <link href="<?php echo base_url(); ?>assets/css/bootstrap.min.css" rel="stylesheet" type="text/css">
        <link href="<?php echo base_url(); ?>assets/css/installation.css" rel="stylesheet" type="text/css">
        <link href="<?php echo base_url(); ?>assets/plugins/pnotify/css/jquery.pnotify.css" media="screen" rel="stylesheet" type="text/css"> 
        <link href="<?php echo base_url(); ?>assets/plugins/sweet-alert/sweet-alert.css" media="screen" rel="stylesheet" type="text/css"> 
        <link href="<?php echo base_url(); ?>assets/css/theme.css" rel="stylesheet" type="text/css">

        <link href="<?php echo base_url(); ?>assets/css/font-awesome.min.css" rel="stylesheet" type="text/css">
        <script type="text/javascript" src="<?php echo base_url(); ?>assets/js/jquery.js"></script>

        <script type="text/javascript" src="<?php echo base_url(); ?>assets/js/bootstrap.min.js"></script> 

        <script type="text/javascript" src="<?php echo base_url(); ?>assets/plugins/pnotify/js/jquery.pnotify.min.js"></script>
        <script type="text/javascript" src="<?php echo base_url(); ?>assets/plugins/pnotify/js/pnotify.buttons.js"></script>
        <script type="text/javascript" src="<?php echo base_url(); ?>assets/plugins/sweet-alert/sweet-alert.js"></script>
        <script type="text/javascript" src='<?php echo base_url(); ?>assets/plugins/jquery-ui/jquery-ui.custom.min.js'></script>
        <script type="text/javascript" src="<?php echo base_url(); ?>assets/plugins/blockUI/jquery.blockUI.js"></script>
        <script type="text/javascript" src="<?php echo base_url(); ?>assets/custom/lang/<?php echo $this->session->userdata('language'); ?>_lang.js"></script>
        <script type="text/javascript" src="<?php echo base_url(); ?>assets/custom/custom.js"></script>

        <script>
            var is_authorized_to_leave = true;
            
            window.onbeforeunload = function (e) {
                if (!is_authorized_to_leave) {
                    var message = "<?php echo $this->lang->line('authorized_to_leave'); ?>",
                            e = e || window.event;
                    // For IE and Firefox
                    if (e) {
                        e.returnValue = message;
                    }

                    // For Safari
                    return message;
                }
            };

            $(document).ready(function () {
                $('#modal_steps').modal('show');
                // setTimeout(function(){ 
                //          var welcome = $("#koriss_welcome").html();
                //          $('#content_holder').fadeOut().empty();
                //          $('#content_holder').append(welcome).fadeIn();
                //  }, 70000);

            });
        </script>
    </head>
    <body>
        <!-- Large modal -->
        <button style="margin:10px;" type="button" class="btn btn-sm btn-primary" data-toggle="modal" data-target="#modal_steps"><i class="fa fa-magic"></i></button>

    <koriss class="hide" id="koriss_welcome">
        <!--
        <img style="position: absolute; top: 0; left: 0;" src="<?php echo base_url(); ?>assets/img/sys/attach.png" alt=""/>
        <div class="license_text">
            <h3 style="text-align: center; margin: -5px 0px 0px;">
        <?php echo $this->lang->line('wlcmtoinswi'); ?>
            </h3>
            <div style="width: 150px; font-size: 15px; text-align: center; margin: 30px auto auto;">
                <select style="text-align: center; margin-top: 10px; width: 100%;">
                    <option value="fr">Francais</option>
                </select>
            </div>
        </div>
        <div class="btn-action">
            <button disabled type="button" class="btn btn-sm btn-inverse"><i class="glyphicon glyphicon-arrow-left"></i></button>
            <button type="button" onclick="move_to_license(this, 'license','welcome')" class="btn btn-sm btn-success"><i class="glyphicon glyphicon-arrow-right"></i></button>
        </div>
        -->
    </koriss>

    <koriss class="hide" id="koriss_license">
        <!--
        <img style="position: absolute; top: 0; left: 0;" src="<?php echo base_url(); ?>assets/img/sys/attach.png" alt=""/>
        
        <fieldset>
            <legend style="padding-left:48px;"><?php echo $this->lang->line('termutilisation'); ?></legend>
            <div class="licensePaper">
            <div style="position: relative; margin-top: 30px;">
                    
                    <h3>Conditions de licence pour les produits Koriss Service (EULA)</h3>

                    <p>
                    <h4>1. Objet du contrat</h4>
                    Koriss Service vous (client) accorde une licence non exclusive pour un produit Koriss Service précis pour une durée, nombre d'utilisateurs et institution limitée ou illimitée en fonctiion du contrat de vente. Cette licence vous octroie le droit d'utiliser le logiciel acquis sur un ordinateur (avec une unité centrale ou un multiprocesseur), ou sur un réseau à la condition que le logiciel soit installer dans un seul ordinateur du réseau.Si vous souhaitez installer un produit de Koriss Service dans plusieurs ordinateurs du réseau, ou dans un autre autre ordinateur, une nouvelle licence est obligatoire pour chacun de ces ordinateurs du réseau. la propriété intellectuelle ou tout autre droit de protection du logiciel restent la propriété de Koriss Service. Vous reconnaissez que la propriété intellectuelle du logiciel, des fichiers, des copies de sécurité ainsi que de la documentation appartient à l'émetteur de la licence. La responsabilité de l'utilisation du programme sous licence selon les termes stipulés dans le contrat incombe à l'acheteur du programme.
                    </p>
                    <p>
                    <h4>2. Mise à jour</h4>
                    Concernant les mises à niveau, le principe suivant est applicable : les mises à niveau sont de nouvelles versions ou des versions complémentaires d'un produit de Koriss Service. Seuls les propriétaires d'un produit de base sont en droit de bénéficier des mises à niveau correspondantes. Pour l'utilisation de mises à niveau, la personne concernée doit être propriétaire et utilisatrice du produit de base. En conséquence, il est interdit de transmettre isolément une mise à niveau à des tiers.
                    </p>

                    <p>
                    <h4>3. Vérification de licence</h4>
                    Certains modules/produits de Koriss Service, requièrent une validation de licence à intervalles réguliers. Ainsi, nous pouvons vérifier qu'il s'agit bien d'une version du logiciel d'origine et que ce dernier est bien utilisé conformément aux conditions de licence en vigueur. Une connexion Internet est requise dans ce but. Si vous ne vous connectez pas à Internet pendant une longue durée, vous recevrez un message d'information à ce propos dans le logiciel dans lequel vous serez prié de vous connecter à Internet.
                    </p>

                    <p>
                    <h4>4. Interdiction de copie ou location</h4>
                    La reproduction entière ou partielle du programme sous licence ainsi que de la documentation qui l'accompagne est strictement interdite. Ceci à l'exception d'une copie de sauvegarde du logiciel.
                    </p>
                    <p>
                    <h4>5. Interdiction de modifications</h4>
                    Conformément au paragraphe 69 alinéas de la loi sur les droits d'auteur, vous n'avez pas le droit d'entreprendre ou de laisser un tiers entreprendre quelque modification que ce soit sur le logiciel sous licence. Il est interdit de désolidariser les composants du logiciel, de transformer le logiciel en code objet, de le décoder, de l'imiter ou de l'utiliser d'une autre manière que ce que le contrat prévoit.
                    </p>
                    <p>
                    <h4>6. Droit à des dommages et intérêts</h4>
                    Les droits de propriété intellectuelle des logiciels sous licence et des fichiers sont à Koriss Service. Pour chacune des violations de ces droits, que vous avez l'obligation de faire appliquer, Koriss Service peut vous réclamer une indemnisation
                    </p>

                    <p>
                    <h4>7. Garantie et responsabilité</h4>
                    <ul>
                        <li>
                            Vous avez connaissance du fait qu'en fonction des avancées technologiques, la présence d'erreurs dans les logiciels et dans la documentation correspondante ne peut pas être exclue et qu'il n'est pas possible de concevoir des programmes de traitement des données de telle sorte qu'aucune erreur ne se produise dans toutes les conditions d'application et selon toutes les exigences du client, ou de telle sorte qu'ils puissent travailler sans heurt en combinaison avec tous les programmes et le matériel informatique de tiers. Koriss Service ne fournit aucune garantie quant à des propriétés spécifiques ni quant à l'utilité du logiciel vis-à-vis de l'utilisation particulière que veut en faire le client.
                        </li>
                        <li>
                            Si Koriss Service met gratuitement à la disposition du client des programmes et des prestations, Koriss Service limite la garantie au cas de la dissimulation dolosive de défauts pour les défauts matériels ou insuffisances juridiques concernant la cession gratuite.
                            <br/>
                            Toute autre responsabilité de Koriss Service se limite, au regard de la cession gratuite, aux cas d'intention délictueuse et de négligence grossière.
                        </li>
                        <li> 
                            En cas de prestations payantes, Koriss Service endosse uniquement les responsabilités suivantes pour les dommages matériels de tous les droits contractuels et hors contrat, y compris la responsabilité lors de négociations de contrat (pour quelque raison juridique que ce soit
                        </li>
                        <li>
                            Une obligation de dédommagement contractuelle ou hors contrat de Koriss Service ainsi que de ses exécutants n'existe que dans le cas d'une violation d'obligations cardinales, c'est-à-dire d'obligations sur l'exécution desquelles le client peut particulièrement compter. L'exclusion de la responsabilité ne vaut pas dans des cas d'intention délictueuse et de négligence grossière. 
                        </li>
                        <li>
                            La responsabilité de Koriss Service ne s'étend ni aux dommages atypiques pour le contrat ni aux dommages imprévisibles. Toute responsabilité pour un manque à gagner et des dommages consécutifs est expressément exclue à moins qu'une intention délictueuse ou une négligence grossière de la part de Koriss Service puisse être prouvée. Vous reconnaissez qu'il est nécessaire de réaliser des copies de sauvegarde régulièrement et méticuleusement afin d'éviter la perte ou la dégradation de vos données. La responsabilité de Koriss Service est donc uniquement engagée dans le cas de dommages causés par la perte de données même lorsque les copies de sauvegarde correspondantes existent.
                        </li>
                        <li>
                            Nonobstant les dispositions ci-dessus, la responsabilité de Koriss Service se limite en tous les cas à un montant équivalent, selon le dommage subi, à quatre fois les frais de licence versés par le client, ou au prix d'achat. Cette exclusion ne vaut pas pour des dommages que Koriss Service aurait causés par intention délictueuse ou par négligence grossière.
                        </li>
                        <li>
                            Dès qu'ils sont décelés, les défauts doivent être déclarés au plus tard au bout de 30 jours. Si pendant ce délai le client fait valoir des anomalies de programmes par rapport à la description, il est en droit de renvoyer à son fournisseur le logiciel défectueux et d'exiger une réparation correspondante. Le défaut doit être éliminé dans un délai approprié, ou, selon la décision de Koriss Service, le produit peut être remplacé par le même produit ou par une nouvelle version du programme aux fonctionnalités comparables. Si une telle réparation (y compris une nouvelle livraison) n'est pas possible dans un délai approprié ou si la réparation n'apporte pas satisfaction, le client est en droit de résilier le contrat (rédhibition) en détruisant toute copie éventuellement faite ou peut prétendre à diminution.
                        </li>

                        <li>
                            Koriss Service assure l'accessibilité du serveur à 98 % en moyenne annuelle pour les fonctionnalités dépendant d'un serveur en ligne. Ce chiffre exclut les périodes durant lesquelles il est impossible d'accéder au serveur via Internet en raison de problèmes techniques ou autres qui se trouvent hors du domaine d'influence de Koriss Service (cas de force majeure, faute commise par des tiers, etc.). Koriss Service désengage expressément sa responsabilité quant à la disponibilité d'éléments extérieurs aux logiciels et requis pour utiliser un logiciel. Koriss Service s'efforcera cependant, dans le cadre de la durée de validité réalisable et convenue, ainsi que dans le cadre de la durée d'utilisation normale du logiciel (lifecycle), c'est-à-dire au moins quatre années après l'octroi de la licence au client, d'assurer l'accessibilité des connexions.
                        </li>
                    </ul>
                    </p>

                    <p>
                    <h4>8. Conditions de licence d'autres fabricants</h4>
                    Si le produit sous licence contient un logiciel supplémentaire, ou est joint à un autre logiciel, les conditions d'utilisation et de licence du fabricant concerné de ce logiciel sont à respecter en plus des présentes conditions. Si le produit sous licence inclut des programmes supplémentaires, vous pouvez consulter les conditions de licence et d'utilisation correspondantes dans le fichier correspondant.
                    </p>

                    <p>
                    <h4>9. Assistance technique</h4>
                    Les utilisateurs enregistrés ont accès à une assistance technique en ligne pendant la durée de validité de la garantie. Cette assistance technique gratuite comprend une aide en cas de questions concernant l'installation du logiciel ou la résolution de problèmes d'installation sur Internet ou par e-mail. En cas de deplacement, il appartiendrais a vous (client) d'en assurer les frais.
                    </p>

                    <p>
                    <h4>10. Validité des conditions de vente</h4>
                    Si l'une ou plusieurs des conditions de ce contrat devenaient caduques, la validité du contrat n'en est pas affectée. Les conditions devenues caduques sont remplacées par des dispositions les plus proches possibles. Le droit de la République Fédérale d'Allemagne s'applique.
                    </p>
                </div>
            </div>
        </fieldset>
        
        <div style="margin-top:15px;" class="input-group">
            <span class="input-group-addon">
                <input id="license_agree" type="checkbox" onchange="activateordesactivate(this)">
            </span>
            <input disabled  id="license_owner" style="width:50%;" placeholder="<?php echo $this->lang->line('readandaccept'); ?>" type="text" class="form-control">
        </div>

        <div class="btn-action">
            <button type="button" onclick="move_to_welcome(this)" class="btn btn-sm btn-inverse"><i class="glyphicon glyphicon-arrow-left"></i></button>
            <button type="button" id="license_btn_next" disabled onclick="move_to_activation(this,'activation','license')" class="btn btn-sm btn-success"><i class="glyphicon glyphicon-arrow-right"></i></button>
        </div>
        -->
    </koriss>

    <koriss class="hide" id="koriss_activation">
        <!--
        <img style="position: absolute; top: 0; left: 0;" src="<?php echo base_url(); ?>assets/img/sys/attach.png" alt=""/>
        <div class="license_text">
            <fieldset style="margin-top:-40px;">
                <legend style="margin-bottom:10px;"><?php echo $this->lang->line('activationprocess'); ?></legend>
                <div id="row_email" class="form-group hide">
                    <label><?php echo $this->lang->line('email'); ?></label>
                    <input id="customer_email" type="text" class="form-control"  placeholder="<?php echo $this->lang->line('email'); ?>">
                </div>
                <div id="row_pwd" class="form-group hide">
                    <label><?php echo $this->lang->line('pwd'); ?></label>
                    <input id="customer_pwd" type="password" class="form-control"  placeholder="<?php echo $this->lang->line('pwd'); ?>">
                </div>
                <div class="form-group">
                    <label><?php echo $this->lang->line('codeinstallation'); ?></label>
                    <input id="codeinstallation" disabled type="text" class="form-control"  placeholder="<?php echo $this->lang->line('codeinstallation'); ?>">
                </div>
                <div class="form-group">
                    <label><?php echo $this->lang->line('serialno'); ?></label>
                    <input id="sys_serial_no" type="text" class="form-control"  placeholder="<?php echo $this->lang->line('serialno'); ?>">
                </div>
                <div id="row_codeactivation" class="form-group">
                    <label><?php echo $this->lang->line('codeactivation'); ?></label>
                    <textarea id="customer_codeactivation" style="height: 130px;" placeholder="<?php echo $this->lang->line('codeactivation'); ?>"></textarea>
                </div>
                <div style="position: absolute; bottom: 5px; left: 40px;" class="checkbox">
                    <label>
                        <input onclick="online_activa(this)" id="ck_onlineactivation" type="checkbox"><?php echo $this->lang->line('onlineactivation'); ?>
                    </label>
                </div>
            </fieldset>
        </div>
        <div class="btn-action">
            <button onclick="move_to_license(this, 'license', 'activation')" type="button" class="btn btn-sm btn-inverse"><i class="glyphicon glyphicon-arrow-left"></i></button>
            <button type="button" onclick="move_to_database(this, 'database', 'activation')" class="btn btn-sm btn-success"><i class="glyphicon glyphicon-arrow-right"></i></button>
        </div>
        -->
    </koriss>

    <koriss class="hide" id="koriss_database">
        <!--
        <img style="position: absolute; top: 0; left: 0;" src="<?php echo base_url(); ?>assets/img/sys/attach.png" alt=""/>
        <div class="license_text">
            <fieldset style="margin-top:-40px;">
                <legend><?php echo $this->lang->line('databaseconfig'); ?></legend>
                <div class="form-group">
                    <label><?php echo $this->lang->line('dbname'); ?></label>
                    <input id="dbname" type="text" class="form-control"  placeholder="<?php echo $this->lang->line('dbname'); ?>">
                </div>
                <div class="form-group">
                    <label><?php echo $this->lang->line('dbserver'); ?></label>
                    <input id="dbserver" type="text" class="form-control" id="exampleInputEmail1" placeholder="<?php echo $this->lang->line('dbserver'); ?>">
                </div>
                <div class="form-group">
                    <label><?php echo $this->lang->line('dbuser'); ?></label>
                    <input id="dbuser" type="text" class="form-control"  placeholder="<?php echo $this->lang->line('dbuser'); ?>">
                </div>
                <div class="form-group">
                    <label><?php echo $this->lang->line('pwd'); ?></label>
                    <input id="dbpwd" type="password" class="form-control"  placeholder="<?php echo $this->lang->line('pwd'); ?>">
                </div>
            </fieldset>
        </div>
        <div class="btn-action">
            <button onclick="move_to_activation(this, 'activation', 'database')" type="button" class="btn btn-sm btn-inverse"><i class="glyphicon glyphicon-arrow-left"></i></button>
            <button type="button" onclick="move_to_check_version(this, 'check_version', 'database')" class="btn btn-sm btn-success"><i class="glyphicon glyphicon-arrow-right"></i></button>
        </div>
        -->
    </koriss>

    <koriss class="hide" id="koriss_check_version">
        <!--
        <img style="position: absolute; top: 0; left: 0;" src="<?php echo base_url(); ?>assets/img/sys/attach.png" alt=""/>
        <div class="license_text">
            <fieldset style="margin-top:-40px;">
                <legend><?php echo $this->lang->line('evaluationteck'); ?></legend>
                <table class="table">
                    <tr>
                        <th colspan="2"><?php echo $this->lang->line('teckrequis'); ?></th>
                    </tr>
                    <tr>
                        <td><?php echo $this->lang->line('droitaccesauxfichierpublic'); ?></td>
                        <td><span id="droitaccesauxfichierpublic" class="label label-warning">-</span></td>
                    </tr>
                    <tr>
                        <td>PHP Version >= 5.5.11</td>
                        <td><span id="php" class="label label-warning">-</span></td>
                    </tr>
                    <tr>
                        <td>Apache Version >= 2.4.9</td>
                        <td><span id="apache" class="label label-warning">-</span></td>
                    </tr>
                    <tr>
                        <td>Mysql Version >= 5.6.16</td>
                        <td><span id="mysql" class="label label-warning">-</span></td>
                    </tr>
                    <tr>
                        <th colspan="2"><?php echo $this->lang->line('recommendation'); ?></th>
                    </tr>
                    <tr>
                        <td>Use of Xampp veersion >=8.3.3</td>
                        <td></td>
                    </tr>
                    <tr>
                        <td>PHP Version >= 5.3.10</td>
                        <td></td>
                    </tr>
                </table>
            </fieldset>
        </div>
        <div class="btn-action">
            <button onclick="move_to_database(this, 'database', 'check_version')" type="button" class="btn btn-sm btn-inverse"><i class="glyphicon glyphicon-arrow-left"></i></button>
            <button type="button" onclick="move_to_confirm_install(this, 'confirm_install', 'check_version')" class="btn btn-sm btn-success"><i class="glyphicon glyphicon-arrow-right"></i></button>
        </div>
        -->
    </koriss>

    <koriss class="hide" id="koriss_confirm_install">
        <!--
       <img style="position: absolute; top: 0; left: 0;" src="<?php echo base_url(); ?>assets/img/sys/attach.png" alt=""/>
       <div class="license_text">
           <img style="margin-top:-40px;" src="<?php echo base_url(); ?>assets/img/sys/end.png" alt=""/>
           <h4 style="font-size: 27px; position: absolute; text-align: center; top: 90px; width: 200px; right: 40px;"><?php echo $this->lang->line('confirminstall'); ?></h4>
       </div>
       <div class="btn-action">
           <button onclick="move_to_check_version(this, 'check_version', 'confirm_install')" type="button" class="btn btn-sm btn-inverse"><i class="glyphicon glyphicon-arrow-left"></i></button>
           <button type="button" onclick="conf_start_installation(this)" class="btn btn-sm btn-success"><i class="glyphicon glyphicon-saved"></i></button>
       </div>
        -->
    </koriss>

    <koriss class="hide" id="koriss_installing">
        <!--
         <img style="position: absolute; top: 0; left: 0;" src="<?php echo base_url(); ?>assets/img/sys/attach.png" alt=""/>
         <div class="license_text">
             <fieldset style="margin-top:-40px;">
                 <legend><?php echo $this->lang->line('installing'); ?></legend>
                 <div class="progress progress-striped active">
                     <div id="installing_progress" class="progress-bar"  role="progressbar" aria-valuenow="2" aria-valuemin="0" aria-valuemax="100" style="width: 2%">
                         <span id="installing_progress_text">2%</span>
                     </div>
                 </div>
                 <div class="thumbnail installing_task" id="installing_task">
                     <div id="task_head" style="heigth:1px;"></div>
                 </div>
             </fieldset>
         </div>
        -->
    </koriss>

    <div id="modal_steps" class="modal fade bs-example-modal-lg" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel">
        <div  class="modal-dialog modal-lg">
            <div class="modal-content">
                <div  id="content_holder" class="modal-body bg_splash">
                    <div class="infos-logo">
                        <img id="koriss_activation_sg_logo" style="width: 240px;" src="<?php echo base_url(); ?>assets/img/sys/logo_color.png" alt=""/>
                    </div>
                    <div id="step_holder" class="infos-content welcome">
                        <img style="position: absolute; top: 0; left: 0;" src="<?php echo base_url(); ?>assets/img/sys/attach.png" alt=""/>
                        <div class="license_text">
                            <h3 style="text-align: center; margin: -5px 0px 0px;">
                                <?php echo $this->lang->line('wlcmtoinswi'); ?>
                            </h3>
                            <div style="width: 150px; font-size: 15px; text-align: center; margin: 30px auto auto;">
                                <select style="text-align: center; margin-top: 10px; width: 100%;">
                                    <option value="fr">Francais</option>
                                </select>
                            </div>
                        </div>
                        <div class="btn-action">
                            <button disabled type="button" class="btn btn-sm btn-inverse"><i class="glyphicon glyphicon-arrow-left"></i></button>
                            <button type="button" onclick="move_to_license(this, 'license', 'welcome')" class="btn btn-sm btn-success"><i class="glyphicon glyphicon-arrow-right"></i></button>
                        </div>
                    </div>
                </div>
            </div>  
        </div>
    </div>
    <form id="submit_form" method="post"  action="<?php echo base_url() ?>installation/start_installation" class="hide">
        <input type="hidden" id="submit_license_owner" name="license_owner"/>
        <input type="hidden" id="submit_activationcode" name="activationcode"/>
        <input type="hidden" id="submit_serialNo" name="serialNo"/>
        <input type="hidden" id="submit_serverurl" name="serverurl"/>
        <input type="hidden" id="submit_serveruser" name="serveruser"/>
        <input type="hidden" id="submit_serveruserpwd" name="serveruserpwd"/>
        <input type="hidden" id="submit_dbname" name="dbname"/>
    </form>


</body>
</html> 
<script type="text/javascript">

    var online_activation_url = '<?php echo $online_activation_url ?>',
            license_owner = "",
            customer_email = "",
            customer_pwd = "",
            activationcode = "",
            dbname = "saaga_gesco_lmd",
            serverurl = "localhost",
            serveruser = "root",
            serveruserpwd = "",
            code_installation = "<?php echo $installation_code; ?>",
            serialNo = '',
            droitaccesauxfichierpublic = false;




    function change_lang(lang) {
        window.reload = "<?php echo base_url(); ?>installation/installation/" + lang;
    }

    function move_to_welcome(me) {
        $("#koriss_activation_sg_logo").fadeOut('slow').removeClass("sg-logo-right");
        $("#step_holder").effect("fold", {}, 900);
        $("#step_holder").empty().removeClass("license").addClass("welcome");
        //$("#step_holder").show("fold", {}, 900);
        $("#step_holder").fadeOut().append(get_content("#koriss_welcome")).show("fold", {}, 900);
    }

    function move_to_license(me, in_class, out_class) {
        $("#koriss_activation_sg_logo").removeClass("sg-logo-right");
        $("#step_holder").effect("fold", {}, 900);
        $("#step_holder").empty().removeClass(out_class).addClass(in_class);
        //$("#step_holder").show("fold", {}, 900);
        $("#step_holder").fadeOut().append(get_content("#koriss_license")).show("fold", {}, 900);
        reset_content('license');
    }

    function move_to_activation(me, in_class, out_class) {
        if (out_class == "license") {
            if ($("#license_owner").val() == "") {
                $("#step_holder").effect("shake");
                notify("<?php echo $this->lang->line('msgownercannotbeempty'); ?>", null, "warning");
                return false;
            }
            set_content("license");
        }

        $("#koriss_activation_sg_logo").fadeIn('slow').addClass("sg-logo-right");
        $("#step_holder").empty().removeClass(out_class).addClass(in_class);
        //$("#step_holder").show("fold", {}, 900);
        $("#step_holder").fadeOut().append(get_content("#koriss_activation")).show("fold", {}, 900);

        reset_content("activation")
    }

    function move_to_database(me, in_class, out_class) {
        if (out_class == "activation") {
            if ($("#ck_onlineactivation").is(":checked")) {
                if (online_activation_url == '') {
                    notify("<?php echo $this->lang->line('online_activation_url_404'); ?>", null, "error");
                    return false;
                }
                try {
                    serialNo = $.trim($("#sys_serial_no").val());
                    customer_email = $.trim($("#customer_email").val());
                    customer_pwd = $.trim($("#customer_pwd").val());
                    installationCode = $.trim($("#codeinstallation").val());
                    wait('body');
                    $.ajax({
                        type: "POST",
                        url: "<?php echo base_url() ?>installation/get_activation_code_online",
                        data: {
                            serialNo: $serialNo,
                            installationCode: installationCode,
                            login: customer_email,
                            pwd: customer_pwd
                        },
                        success: function (data) {
                            unwait();
                            result = isjson(data);
                            if (result) {
                                switch ($.trim(result.status)) {
                                    case "success":
                                        activationcode = result.activationCode;

                                        notify("<?php echo $this->lang->line('validkey'); ?>", null, "success");

                                        $("#koriss_activation_sg_logo").fadeIn('slow').addClass("sg-logo-right");
                                        $("#step_holder").empty().removeClass(out_class).addClass(in_class);
                                        //$("#step_holder").show("fold", {}, 900);
                                        $("#step_holder").fadeOut().append(get_content("#koriss_database")).show("fold", {}, 900);
                                        reset_content("database");
                                        break;
                                    case "error":
                                        switch ($.trim(result.errorCode)) {
                                            case 'licenseBeingUsed':
                                                notify("<?php echo $this->lang->line('licenseBeingUsed'); ?>", null, "warning");
                                                return false;
                                                break;
                                            case '500_db_update':
                                                notify("<?php echo $this->lang->line('500_db_update'); ?>", null, "warning");
                                                return false;
                                                break;
                                            case 'licenseNotFound':
                                                notify("<?php echo $this->lang->line('licenseNotFound'); ?>", null, "warning");
                                                return false;
                                                break;
                                            case 'customerNotFound':
                                                notify("<?php echo $this->lang->line('customerNotFound'); ?>", null, "warning");
                                                return false;
                                                break;
                                            default:
                                                notify("<?php echo $this->lang->line('onlineActivationerror'); ?>", null, "warning");
                                                return false;
                                                break;
                                        }
                                        break
                                    default:
                                        notify("<?php echo $this->lang->line('invalidkey'); ?>", null, "error");
                                }
                            } else {
                                notify("<?php echo $this->lang->line('jsserverencountererror'); ?>", null, "error");
                            }
                        }
                    });
                } catch (err) {
                    unwait();
                    notify(err, null, "error");
                }
            } else {
                if ($("#sys_serial_no").val() == '' || $("#customer_codeactivation").val() == '') {
                    notify("<?php echo $this->lang->line('cannotbeempty'); ?>", null, "error");
                    $("#step_holder").effect("shake");
                    return false;
                }
                try {
                    wait('body');
                    $.ajax({
                        type: "POST",
                        url: "<?php echo base_url() ?>installation/verify_activation_code",
                        data: {
                            serialNo: $.trim($("#sys_serial_no").val()),
                            installationCode: $.trim($("#codeinstallation").val()),
                            activationCode: $.trim($("#customer_codeactivation").val())
                        },
                        success: function (data) {
                            unwait();
                            result = isjson(data);
                            if (result) {
                                switch ($.trim(result.status)) {
                                    case "success":
                                        set_content("activation");
                                        notify("<?php echo $this->lang->line('validkey'); ?>", null, "success");

                                        $("#koriss_activation_sg_logo").fadeIn('slow').addClass("sg-logo-right");
                                        $("#step_holder").empty().removeClass(out_class).addClass(in_class);
                                        //$("#step_holder").show("fold", {}, 900);
                                        $("#step_holder").fadeOut().append(get_content("#koriss_database")).show("fold", {}, 900);
                                        reset_content("database");
                                        break;
                                    default:
                                        notify("<?php echo $this->lang->line('invalidkey'); ?>", null, "error");
                                }
                            } else {
                                notify("<?php echo $this->lang->line('jsserverencountererror'); ?>", null, "error");
                            }
                        }
                    });
                } catch (err) {
                    unwait();
                    notify(err, null, "error");
                }
            }
        } else {
            $("#koriss_activation_sg_logo").fadeIn('slow').addClass("sg-logo-right");
            $("#step_holder").empty().removeClass(out_class).addClass(in_class);
            //$("#step_holder").show("fold", {}, 900);
            $("#step_holder").fadeOut().append(get_content("#koriss_database")).show("fold", {}, 900);
            reset_content("database");
        }

    }

    function move_to_check_version(me, in_class, out_class) {

        if (out_class == "database") {
            set_content("database");
            if (serverurl == '' || serveruser == '' || dbname == '') {
                notify("<?php echo $this->lang->line('dataincomplet'); ?>", null, "error");
                $("#step_holder").effect("shake");
            }
            try {
                wait('body');
                $.ajax({
                    type: "POST",
                    url: "<?php echo base_url() ?>installation/database_pre_setting",
                    data: {
                        serverurl: serverurl,
                        serveruser: serveruser,
                        serveruserpwd: serveruserpwd,
                        dbname: dbname
                    },
                    success: function (data) {
                        unwait();
                        result = isjson(data);
                        if (result) {
                            switch ($.trim(result.status)) {
                                case "success":
                                    $("#koriss_activation_sg_logo").fadeIn('slow').addClass("sg-logo-right");
                                    $("#step_holder").empty().removeClass(out_class).addClass(in_class);
                                    //$("#step_holder").show("fold", {}, 900);
                                    $("#step_holder").fadeOut().append(get_content("#koriss_check_version")).show("fold", {}, 900);
                                    check_version_setting();
                                    break;
                                case "error":
                                    if ($.trim(result.errorCode) == 'dbNotCreated') {
                                        notify("<?php echo $this->lang->line('dbNotCreated'); ?>", null, "error");
                                    } else {
                                        notify("<?php echo $this->lang->line(''); ?>", null, "error");
                                    }
                                    return 0;
                                    break;
                                default:
                                    notify("<?php echo $this->lang->line('dbNotSet'); ?>", null, "error");
                            }
                        } else {
                            notify("<?php echo $this->lang->line('jsserverencountererror'); ?>", null, "error");
                        }
                    }
                });
            } catch (err) {
                unwait();
                notify(err, null, "error");
            }

        } else {
            $("#koriss_activation_sg_logo").fadeIn('slow').addClass("sg-logo-right");
            $("#step_holder").empty().removeClass(out_class).addClass(in_class);
            //$("#step_holder").show("fold", {}, 900);
            $("#step_holder").fadeOut().append(get_content("#koriss_check_version")).show("fold", {}, 900);
            check_version_setting();
        }
    }


    function move_to_confirm_install(me, in_class, out_class) {
        if (out_class == "check_version") {
            check_version_setting();
            if (!droitaccesauxfichierpublic) {
                notify("<?php echo $this->lang->line('error_droitaccesauxfichierpublic'); ?>: <br/>" + $("#droitaccesauxfichierpublic").attr("data-files"), null, "error");
                return o;
            }
        }
        $("#koriss_activation_sg_logo").removeClass("sg-logo-right");
        $("#step_holder").empty().removeClass(out_class).addClass(in_class);
        //$("#step_holder").show("fold", {}, 900);
        $("#step_holder").fadeOut().append(get_content("#koriss_confirm_install")).show("fold", {}, 900);
    }

    function check_version_setting() {
        try {
            wait('body');
            $.ajax({
                type: "POST",
                url: "<?php echo base_url() ?>installation/technical_evaluation",
                success: function (data) {
                    unwait();
                    result = isjson(data);
                    if (result) {
                        switch ($.trim(result.status)) {
                            case "success":
                                if ($.trim(result.php) == 'true') {
                                    $('#php').attr("class", 'label label-success').html('<i class="glyphicon glyphicon-ok"></i>');
                                } else {
                                    $('#php').attr("class", 'label label-warning').html('<i class="glyphicon glyphicon-remove"></i>');
                                }

                                if ($.trim(result.apache) == 'true') {
                                    $('#apache').attr("class", 'label label-success').html('<i class="glyphicon glyphicon-ok"></i>');
                                } else {
                                    $('#apache').attr("class", 'label label-warning').html('<i class="glyphicon glyphicon-remove"></i>');
                                }

                                if ($.trim(result.mysql) == 'true') {
                                    $('#mysql').attr("class", 'label label-success').html('<i class="glyphicon glyphicon-ok"></i>');
                                } else {
                                    $('#mysql').attr("class", 'label label-warning').html('<i class="glyphicon glyphicon-remove"></i>');
                                }

                                if ($.trim(result.un_validated_path) == '') {
                                    droitaccesauxfichierpublic = true;
                                    $('#droitaccesauxfichierpublic').attr("class", 'label label-success').html('<i class="glyphicon glyphicon-ok"></i>');
                                } else {
                                    droitaccesauxfichierpublic = false;
                                    $('#droitaccesauxfichierpublic').attr("class", 'label label-warning').html('<i class="glyphicon glyphicon-remove"></i>').attr("data-files", $.trim(result.un_validated_path));
                                }
                                break;
                            default:
                                notify("<?php echo $this->lang->line(''); ?>", null, "error");
                        }
                    } else {
                        notify("<?php echo $this->lang->line('jsserverencountererror'); ?>", null, "error");
                    }
                }
            });
        } catch (err) {
            unwait();
            notify(err, null, "error");
        }
    }

    function conf_start_installation(me) {
        confirmbox("start_installation()");
    }

    function installing_wait() {
        $("html").attr("data-waitContentenair", 'body');
        $('body').block({
            message: '<h2><i class="fa fa-spinner fa-spin vd_green"></i></h2>',
            css: {
                border: 'none',
                padding: '15px',
                background: 'none',
            },
            overlayCSS: {backgroundColor: '#FFF'},
            timeout: 500000
        });
    }

    function start_installation() { 
           $('#submit_license_owner').val($.trim(license_owner));
           $('#submit_serialNo').val($.trim(serialNo));
           $('#submit_activationcode').val($.trim(activationcode));
           $('#submit_serverurl').val($.trim(serverurl));
           $('#submit_serveruser').val($.trim(serveruser));
           $('#submit_dbname').val($.trim(dbname));
           $("#submit_form").submit();
//        $("#koriss_activation_sg_logo").fadeIn('slow').addClass("sg-logo-right");
//        $("#step_holder").empty().removeClass('confirm_install').addClass('installing');
//        $("#step_holder").fadeOut().append(get_content("#koriss_installing")).show("fold", {}, 100);
//
//        try {
//            installing_wait();
//            is_authorized_to_leave = false;
//            $.ajax({
//                type: "POST",
//                url: "<?php echo base_url() ?>installation/start_installation",
//                data: {
//                    license_owner: $.trim(license_owner),
//                    serialNo: $.trim(serialNo),
//                    activationcode: $.trim(activationcode),
//                    serverurl: $.trim(serverurl),
//                    serveruser: $.trim(serveruser),
//                    serveruserpwd: $.trim(serveruserpwd),
//                    dbname: $.trim(dbname)
//                },
//                success: function (data) {
//                    is_authorized_to_leave = true
//                    result = isjson(data);
//                    if (result) {
//                        setTimeout(function () {
//                            $(result.currentTask).insertAfter("#task_head");
//                            $("#installing_progress").css("width", result.percentageComplete + "%");
//                            $("#installing_progress_text").html(result.percentageComplete + "%");
//
//                            if ($.trim(result.currentTask) == "finish") {
//                                msgbox("<?php echo $this->lang->line('congrat'); ?>", 'Sublime Gestionnaire', 'success');
//                                window.location = '<?php echo base_url(); ?>session/close_installation';
//                            }
//                        }, 1000);
//
//                    } else {
//                        notify("<?php echo $this->lang->line('jsserverencountererror'); ?>", null, "error");
//                    }
//                }
//            });
//        } catch (err) {
//            is_authorized_to_leave = true;
//            unwait();
//            notify(err, null, "error");
//        }
    }

    function get_content(koriss) {
        var content = $(koriss).html();
        return  content.replace("<!--","").replace("-->", "");
    }

    function activateordesactivate(me) {
        if ($(me).is(":checked")) {
            $("#license_owner").prop("disabled", false);
            $("#license_btn_next").prop("disabled", false);
        } else {
            $("#license_owner").prop("disabled", true);
            $("#license_btn_next").prop("disabled", true);
        }
    }

    function reset_content(current_step) {
        switch (current_step) {
            case "license":
                $("#license_owner").val(license_owner);
                if (license_owner != "") {
                    $("#license_agree").prop("checked", true);
                    $("#license_owner").prop("disabled", false);
                    $("#license_btn_next").prop("disabled", false);
                }
                break;
            case "database":
                $("#dbserver").val(serverurl);
                $("#dbuser").val(serveruser);
                $("#dbpwd").val(serveruserpwd);
                $("#dbname").val(dbname);
                break;
            case "activation":
                $("#customer_email").val(customer_email);
                $("#customer_pwd").val(customer_pwd);
                $("#sys_serial_no").val(serialNo);
                $("#customer_codeactivation").val(activationcode);
                $("#codeinstallation").val(code_installation);
                break;
        }
    }

    function set_content(current_step) {
        switch (current_step) {
            case "license":
                license_owner = $("#license_owner").val();
                break;
            case "database":
                serverurl = $.trim($("#dbserver").val());
                serveruser = $.trim($("#dbuser").val());
                serveruserpwd = $.trim($("#dbpwd").val());
                dbname = $.trim($("#dbname").val());
                break;
            case "activation":
                serialNo = $.trim($("#sys_serial_no").val());
                customer_email = $.trim($("#customer_email").val());
                customer_pwd = $.trim($("#customer_pwd").val());
                activationcode = $.trim($("#customer_codeactivation").val());
                break;
        }
    }

    function online_activa(me) {
        if ($(me).is(":checked")) {
            $("#row_email").fadeIn().removeClass("hide");
            $("#row_pwd").fadeIn().removeClass("hide");
            $("#row_codeactivation").fadeOut().addClass("hide");
        } else {
            $("#row_email").fadeOut().addClass("hide");
            $("#row_pwd").fadeOut().addClass("hide");
            $("#row_codeactivation").fadeIn().removeClass("hide");
        }
    }

</script>

<style type="text/css">
    .modal-body{
        min-height: 450px;
    }

    .bg_splash{
        background :url("<?php echo base_url(); ?>assets/img/sys/splash.png");
        background-size: 100% 100%;
    }

    .modal-footer{
        min-height: 40px;
    }

    .infos-logo{
        width: 100%;
        text-align: center;
    }

    .sg-logo-right{
        position:absolute !important;
        right: 110px !important;
    }






    .sys-infos{
        background: url('<?php echo base_url(); ?>assets/img/sys/splash.png');
        background-size: 100% 100%;
        width: 100%;
        height: 400px;
    }



    .infos-content{
        background: #fff;
        bottom: 5px;
        box-shadow: 10px 10px 15px #427e5f;
        float: left;
        margin: 10px;
        min-width: 260px;
        padding: 10px;
        position: absolute;
        border-radius: 10px;
    }

    .infos-logo{
        width: 100%;
        text-align: center;
    }

    .license_text{
        padding: 45px 0 5px 30px;
    }

    .libtext{
        font-weight: bold;
    }

    .btn-action{
        position: absolute;
        bottom: 10px;
        right: 10px;
        padding-top: 10px;
    }

    .btn-inverse{
        background: #35694F !important;
        color: #fff !important;
    }

    .welcome{
        height: 300px;
        width: 54%;
    }

    .license{
        height: 420px;
        width: 95%;
    }

    .activation{
        height: 420px;
        width: 54%;
    }

    .database{
        height: 420px;
        width: 54%;
    }

    .check_version{
        height: 420px;
        width: 54%;
    }

    .confirm_install{
        height: 300px;
        width: 54%;
    }

    .installing{
        height: 420px;
        width: 54%;
    }

    .installing_task{
        width: 100%;
        overflow-y: auto;
        overflow-x: hidden;
        height: 300px;
    }

    .task{
        margin: 0;
        max-width: 300px;
    }


    .licensePaper{
        height: 300px;
        width: 100%;
        overflow-y: scroll;
        overflow-x: hidden;
        padding-right:10px;
        padding-left:10px;
        border-bottom: 3px solid #35694f;

    }

</style>