<div class="vd_head-section clearfix"><!-- header start -->
    <div class="vd_panel-header">
        <ul class="breadcrumb">
            <li><a href="javascript:" onclick="ajaxview('<?php echo base_url(); ?>administration/admin_home')"><span class="fa fa-home"></span> <?php echo $this->lang->line('SYS-ADMIN'); ?></a> </li>
            <li class="active"><span class="fa fa-play"></span>  <?php echo $this->lang->line('license'); ?></li>
        </ul>

        <div class="vd_panel-menu hidden-sm hidden-xs" data-intro="<strong>Expand Control</strong><br/>To expand content page horizontally, vertically, or Both. If you just need one button just simply remove the other button code." data-step=5  data-position="left">
            <div data-action="remove-navbar" onclick="koriss_removeNavbar()" data-original-title="Remove Navigation Bar Toggle" data-toggle="tooltip" data-placement="bottom" class="remove-navbar-button menu"> <i class="fa fa-arrows-h"></i> </div>
            <div data-action="remove-header" onclick="koriss_removeHeader()" data-original-title="Remove Top Menu Toggle" data-toggle="tooltip" data-placement="bottom" class="remove-header-button menu"> <i class="fa fa-arrows-v"></i> </div>
            <div data-action="fullscreen" onclick="koriss_fullscreen()" data-original-title="Remove Navigation Bar and Top Menu Toggle" data-toggle="tooltip" data-placement="bottom" class="fullscreen-button menu"> <i class="glyphicon glyphicon-fullscreen"></i> </div>
        </div>
    </div>
</div><!-- header end -->

<div class="vd_content-section clearfix"> <!-- Main content start -->
    <div class="row">
        <div class="col-sm-12">
            <div class="panel widget light-widget">
                <div style="padding:40px; height: 800px; overflow-y: auto;" class="panel-body thumbnail">
                    <div class="infos-content1">
                        <img style="position: absolute; top: 0; left: 0;" src="<?php echo base_url(); ?>public/img/sys/attach.png" alt=""/>
                        <div class="license_text1">
                            <p>
                                <span class="libtext1"><?php echo $this->lang->line('noUser'); ?> : </span>
                                <span><?php echo $noUser; ?></span>
                            </p>
                            <p>
                                <span class="libtext1"><?php echo $this->lang->line('noIns'); ?> : </span>
                                <span><?php echo $noIns; ?></span>
                            </p>
                            <p>
                                <span class="libtext1"><?php echo $this->lang->line('anneefiscal'); ?> : </span>
                                <span><?php echo $this->lang->line('unlimited'); ?></span>
                            </p>
                        </div>
                    </div>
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
            </div>
        </div>

    </div> 

</div><!-- Main content end -->
<style>
    .infos-content1{
        padding: 10px;
        position: relative;
        width: 400px;
        background: #fff;
        box-shadow: 10px 10px 15px #427e5f;
        height: 120px;
        margin: -30px 10px 10px -35px;
        min-width: 260px;
        padding: 10px;
        border-radius: 10px;

    }
    .license_text1{
        padding: 15px 0 5px 30px;
    }

    .libtext1{
        font-weight: bold;
    }


</style>


