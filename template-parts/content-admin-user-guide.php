<div class="aypq-guide">

    <h1 class="aypq-guide__title aypq-guide__title--main"><?php esc_html_e( 'User Guide', THEME_DOMAIN ); ?></h1>

    <div class="accordions">

        <div class="accordion">
            <a href="#" class="aypq-guide__title accordion__toggler" data-target="#accordion-content-0">
                Modification du contenu d'une page
            </a>
            <div class="aypq-guide__content accordion__content" id="accordion-content-0">
                
                <div class="accordion lvl-2">
                    <a href="#" class="aypq-guide__title accordion__toggler" data-target="#accordion-content-0-1">
                        1. Modifier un bloc de texte
                    </a>
                    <div class="aypq-guide__content accordion__content" id="accordion-content-0-1">
                        <p>Cliquez sur le <strong>texte existant</strong> pour l'éditer directement. Vous pouvez taper ou coller votre nouveau contenu.</p>
                        <p>Utilisez la <strong>barre d'outils flottante</strong> pour mettre en forme le texte : gras, italique, alignement, ajout de lien, etc.</p>
                        <?php aypq_get_user_guide_image( 'user-guide-toolbar.png' ); ?>
                        <h5>Pour ajouter un nouveau bloc de texte :</h5>
                        <ol>
                            <li>Cliquez sur le bouton <?php aypq_get_user_guide_image( 'user-guide-icon-plus.png' ); ?> en haut ou entre les blocs.</li>
                            <li>Choisissez <strong>Paragraphe</strong>.</li>                            
                        </ol>
                        <?php aypq_get_user_guide_image( 'user-guide-blocks.png' ); ?>
                    </div>
                </div>

                <div class="accordion lvl-2">
                    <a href="#" class="aypq-guide__title accordion__toggler" data-target="#accordion-content-0-2">
                        2. Ajouter ou modifier une image
                    </a>
                    <div class="aypq-guide__content accordion__content" id="accordion-content-0-2">
                        <h5>Pour modifier une image existante :</h5>
                        <ol>
                            <li>Cliquez sur l'image pour l'éditer.</li>
                            <li>Utilisez la barre latérale pour changer l'image, ajuster la taille ou ajouter un <em>texte alternatif</em>.</li>
                        </ol>
                        <?php aypq_get_user_guide_image( 'user-guide-image.jpg' ); ?>
                        <h5>Pour ajouter une nouvelle image :</h5>
                        <ol>
                            <li>Cliquez sur <?php aypq_get_user_guide_image( 'user-guide-icon-plus.png' ); ?> puis sélectionnez <strong>Image</strong>.</li>
                            <li>Choisissez : <em>Téléverser</em>, <em>Bibliothèque de médias</em> ou <em>Insérer depuis une URL</em>.</li>
                        </ol>
                        <p><strong>IMPORTANT</strong>&nbsp;: Compressez vos images avant de les importer sur le site. Il existe plusieurs outils pour cela, notamment <a href="https://compressor.io/" target="_blank">Compressor.io</a> ou <a href="https://tinypng.com/" target="_blank">TinyPNG</a>.</p>
                        <?php aypq_get_user_guide_image( 'user-guide-image-new.png' ); ?>
                    </div>
                </div>

                <div class="accordion lvl-2">
                    <a href="#" class="aypq-guide__title accordion__toggler" data-target="#accordion-content-0-2">
                        3. Ajouter ou modifier un bouton
                    </a>
                    <div class="aypq-guide__content accordion__content" id="accordion-content-0-2">
                        <h5>Pour modifier un bouton existant :</h5>
                        <ol>
                            <li>Cliquez sur le bouton pour modifier son texte.</li>
                            <li>Dans la barre latérale, changez l'<em>alignement</em> <?php aypq_get_user_guide_image( 'user-guide-icon-align.png' ); ?> ou le <em>lien</em> <?php aypq_get_user_guide_image( 'user-guide-icon-link.png' ); ?></li>
                        </ol>
                        <h5>Pour ajouter un nouveau bouton :</h5>
                        <ol>
                            <li>Cliquez sur <?php aypq_get_user_guide_image( 'user-guide-icon-plus.png' ); ?> puis sélectionnez <strong>Boutons</strong>. Si l'option n'apparaît pas, cliquez sur <strong>Tout parcourir</strong> et cliquez sur <strong>Boutons</strong> dans le menu de gauche.</li>
                            <li>Ajoutez le texte et définissez l'URL du lien en cliquant sur l'îcone <?php aypq_get_user_guide_image( 'user-guide-icon-link.png' ); ?></li>
                        </ol>
                        <?php aypq_get_user_guide_image( 'user-guide-button.png' ); ?>
                    </div>
                </div>

                <div class="accordion lvl-2">
                    <a href="#" class="aypq-guide__title accordion__toggler" data-target="#accordion-content-0-4">
                        4. Ajouter un modifier le sous-titre d'une page
                    </a>
                    <div class="aypq-guide__content accordion__content" id="accordion-content-0-4">
                        <p>Modifiez le contenu du champ <strong>Sous-titre de la page</strong>, qui se situe au bas de la page sous l'éditeur principal.</p>
                        <p><?php aypq_get_user_guide_image( 'user-guide-page-subtitle.png' ); ?></p>
                    </div>
                </div>

                <div class="accordion lvl-2">
                    <a href="#" class="aypq-guide__title accordion__toggler" data-target="#accordion-content-0-5">
                        5. Prévisualiser les modifications
                    </a>
                    <div class="aypq-guide__content accordion__content" id="accordion-content-0-5">
                        <p>Si vous souhaitez voir vos modifications avant de les publier :</p>
                        <ol>
                            <li>Cliquez sur l'icône <?php aypq_get_user_guide_image( 'user-guide-icon-laptop.png' ); ?> en haut à droite.</li>
                            <li>Sélectionnez un format d'écran entre ordinateur, tablette ou mobile.</li>
                            <li>Cliquez sur <strong>Prévisualiser dans un nouvel onglet</strong>.</li>
                        </ol>
                        <p><?php aypq_get_user_guide_image( 'user-guide-changes-preview.png' ); ?></p>
                    </div>
                </div>

                <div class="accordion lvl-2">
                    <a href="#" class="aypq-guide__title accordion__toggler" data-target="#accordion-content-0-6">
                        6. Enregistrer les modifications
                    </a>
                    <div class="aypq-guide__content accordion__content" id="accordion-content-0-6">
                        <p>Une fois vos modifications terminées, cliquez en haut à droite sur :</p>
                        <p><?php aypq_get_user_guide_image( 'user-guide-button-update.png' ); ?> si la page est déjà publiée.</p>
                        <p><?php aypq_get_user_guide_image( 'user-guide-button-publish.png' ); ?> s'il s'agit d'une nouvelle page.</p>
                    </div>
                </div>
                <p><b>Astuce</b> : Utilisez l'icône <strong>≡</strong> en haut à gauche de l'éditeur pour ouvrir le plan de page. Cela vous permet de visualiser tous les blocs et de naviguer rapidement.</p>
                <p>
                    <b>À noter</b> : 
                    Les informations ci-dessus concernant la modification de contenu sont non-exhaustives. 
                    Le présent guide ne s'applique qu'aux éléments de contenu basiques, tels que les textes, les boutons, les images, les liens et les blocs de texte. Si vous souhaitez utiliser d'autres types de contenu, vous pouvez consulter la <a href="https://fr.wordpress.org/support/" target="_blank">documentation officielle de WordPress</a>. Il est toutefois possible que l'apparence de ces éléments ne soient pas adaptée au design de votre site.
                 </p>
            </div>
        </div>

        <div class="accordion">
            <a href="#" class="aypq-guide__title accordion__toggler" data-target="#accordion-content-1">
                Gestion de la boutique
            </a>
            <div class="aypq-guide__content accordion__content" id="accordion-content-1">
                <div class="accordion lvl-2">
                    <a href="#" class="aypq-guide__title accordion__toggler" data-target="#accordion-content-1-1">
                        Ajouter ou modifier un produit
                    </a>
                    <div class="aypq-guide__content accordion__content" id="accordion-content-1-1">
                        <ol>
                            <li>
                                <h4>Accéder à l'interface des produits 🧩</h4>
                                <p>
                                    <ul>
                                        <li>Dans le tableau de bord WordPress, allez dans Produits → Tous les produits.</li>
                                        <li>Pour modifier : cliquez sur le nom d'un produit.</li>
                                        <li>Pour ajouter : cliquez sur Ajouter un produit en haut.</li>
                                    </ul>
                                </p>
                                <p><?php aypq_get_user_guide_image( 'user-guide-wc-menu-products.png' ); ?></p>
                            </li>
                            <li>
                                <h4>Remplir les informations de base ✏️</h4>
                                <h5>Nom du produit</h5> 
                                <ul>
                                    <li>C'est le titre qui sera affiché sur la page du produit (Exemple : « Pharmacie à tiroir »).</li>
                                </ul>
                                <h5>Description du produit</h5> 
                                <ul>
                                    <li>Saisie dans le grand éditeur de texte.</li>
                                    <li>C'est le contenu principal visible dans l'onglet « Description ».</li>
                                    <li>Peut inclure des paragraphes, des listes, des images, etc.</li>
                                    <li>Les onglets «&nbsp;Visuel&nbsp;» et «&nbsp;Code&nbsp;» permettent respectivement de modifier le contenu de manière visuelle et intuitive, ou de manière avancée en écrivant du code HTML.</li>
                                </ul>
                                <p><?php aypq_get_user_guide_image( 'user-guide-wc-product-name-description.png' ); ?></p>
                            </li>
                            <li>
                                <?php aypq_get_user_guide_image( 'user-guide-wc-product-data.png', 'right' ); ?>                               
                                <h4>Données du produit 💲</h4>
                                <p>Dans la boîte « Données du produit », vous gérez les paramètres commerciaux du produit.</p>
                                <h5>Types de produit</h5>
                                <ol>
                                    <li>
                                        <p><strong>Produit simple</strong> : </p>
                                        <p>Un produit simple est un article sans options. C'est le type de produit le plus courant. <br>Exemples&nbsp;: Un livre, un t-shirt offert en taille unique, une affiche 24x36.</p>
                                        <p><strong>Caractéristiques</strong> :</p>
                                        <ul>
                                            <li>Prix unique</li>
                                            <li>Aucun choix à faire pour l'acheteur</li>
                                            <li>Peut inclure une image, un prix, une description, une gestion de stock, etc.</li>
                                        </ul>
                                    </li>
                                    <li>
                                        <p><strong>Produit variable</strong> : </p>
                                        <p>Un produit variable est un article qui offre plusieurs options à l'acheteur, comme des tailles ou des couleurs. Chaque combinaison d'options devient une variation avec ses propres paramètres (prix, stock, image, etc.). Exemple&nbsp;: Un t-shirt offert en tailles S, M, L et en couleurs rouge, noir, blanc.</p>
                                        <p><strong>Étapes pour créer un produit variable</strong> :</p>
                                        <ol>
                                            <li>Choisissez « Produit variable » dans le menu déroulant du type de produit.</li>
                                            <li>Allez dans l'onglet Attributs pour définir les options (ex. : Taille, Couleur).</li>
                                            <li>Cochez « Utilisé pour les variations », puis enregistrez.</li>
                                            <li>Allez dans « Variations » et créez une variation pour chaque combinaison possible.</li>
                                        </ol>
                                        <p><strong>Chaque variation peut avoir</strong> : </p>
                                        <ul>
                                            <li>Un prix spécifique</li>
                                            <li>Son propre stock</li>
                                            <li>Une image différente</li>
                                            <li>Des délais de livraison distincts</li>
                                        </ul>
                                    </li>
                                </ol>
                                <p><?php aypq_get_user_guide_image( 'user-guide-wc-attributes.png' ); ?></p>
                                <p><?php aypq_get_user_guide_image( 'user-guide-wc-variations.png' ); ?></p>
                                <h5>Prix</h5>
                                <ul>
                                    <li><strong>Prix normal</strong> : le prix régulier.</li>
                                    <li><strong>Prix promotionnel</strong> : un rabais (peut inclure des dates de début/fin).</li>
                                </ul>
                                <h5>Inventaire</h5>
                                <ul>
                                    <li><strong>UGS (SKU)</strong> : identifiant unique du produit (facultatif). Exemple : AYPQ025</li>
                                    <li><strong>Stock</strong> : activez la gestion du stock si vous limitez les quantités.</li>
                                    <li><strong>Statut du stock</strong> : en stock / en rupture / en commande.</li>
                                </ul>
                                <h5>Expédition</h5>
                                <ul>
                                    <li>Entrez les dimensions et le poids si nécessaire (surtout pour les produits livrables).</li>
                                </ul>
                                <h5>Produits liés</h5>
                                <ul>
                                    <li><strong>Ventes croisées</strong> : s'affichent dans le panier.</li>
                                    <li><strong>Produits suggérés</strong> : visibles sur la fiche produit.</li>
                                </ul>
                                <h5>Attributs</h5>
                                <ul>
                                    <li>Sert à définir des caractéristiques (ex. : taille, couleur).</li>
                                    <li>Obligatoire pour les produits variables.</li>
                                    <li>On peut créer de nouveaux attributs ou en réutiliser des globaux.</li>
                                    <li>Une fois ajoutés, cochez <strong>« Utilisé pour les variations »</strong> si nécessaire (pour les produits variables seulement).</li>
                                </ul>
                                <h5>Avancé</h5>
                                <ul>
                                    <li><strong>Note d'achat</strong> : message personnalisé après l'achat (ex. : instructions).</li>
                                    <li><strong>Ordre du menu</strong> : permet de classer manuellement les produits.</li>
                                    <li><strong>Activer les avis clients</strong> : cochez pour permettre les évaluations.</li>
                                </ul>
                            </li>
                            <li>
                                <h4>Images du produit 🖼️</h4>
                                <h5>Image produit</h5>
                                <ul>
                                    <li>C'est l'image principale affichée sur les listes et la page du produit.</li>
                                </ul>
                                <h5>Galerie produit</h5>
                                <ul>
                                    <li>Permet d'ajouter plusieurs images (ex. : différents angles du produit).</li>
                                </ul>
                                <p><?php aypq_get_user_guide_image( 'user-guide-wc-image-gallery.png' ); ?></p>
                            </li>
                            <li>
                                <h4>Catégories de produits 🏷️</h4>
                                <p>Les catégories permettent de classer facilement les produits. Un produit peut avoir plusieurs catégories.</p>
                                <p><?php aypq_get_user_guide_image( 'user-guide-wc-categories.png' ); ?></p>
                            </li>
                            <li>
                                <h4> Publier ou mettre à jour ✅</h4>
                                <p>Une fois vos modifications terminées, cliquez en haut à droite sur :</p>                            
                                <p><?php aypq_get_user_guide_image( 'user-guide-button-update.png' ); ?> si le produit est déjà publié.</p>
                                <p><?php aypq_get_user_guide_image( 'user-guide-button-publish.png' ); ?> s'il s'agit d'un nouveau produit.</p>
                            </li>
                        </ol>
                        <p>Pour des informations plus approfondies, consultez la <a href="https://woocommerce.com/documentation/documentation-en-francais/" target="_blank">documentation officielle de WooCommerce</a>.</p>
                    </div>
                    <a href="#" class="aypq-guide__title accordion__toggler" data-target="#accordion-content-1-2">
                        Configurer la boutique
                    </a>
                    <div class="aypq-guide__content accordion__content" id="accordion-content-1-2">
                        <p><?php aypq_get_user_guide_image( 'user-guide-wc-menu-settings.png', 'right' ); ?></p>
                        <ol>
                            <li>
                                <h4>Accéder aux réglages de WooCommerce 🛠️</h4>
                                <ul>
                                    <li>Dans le tableau de bord WordPress, allez dans <strong>WooCommerce → Réglages</strong>.</li>
                                    <li>Chaque onglet contient des options pour une partie précise de votre boutique.</li>
                                </ul>
                                
                            </li>

                            <li>
                                <h4>Onglet « Général » 🌍</h4>
                                <ul>
                                    <li><strong>Adresse de la boutique</strong> : utilisée pour calculer les taxes et les frais de livraison.</li>
                                    <li><strong>Options générales</strong> : choix du pays de vente, pays de livraison, activer les taxes, etc.</li>
                                    <li><strong>Options de devise</strong> : devise utilisée dans la boutique (ex. : CAD), séparateur décimal, etc.</li>
                                </ul>
                            </li>

                            <li>
                                <h4>Onglet « Produits » 🧩</h4>
                                <ul>
                                    <li><strong>Page boutique</strong> : sélectionnez la page utilisée comme vitrine.</li>
                                    <li><strong>Mesures</strong> : unités pour le poids et les dimensions.</li>
                                    <li><strong>Commentaires</strong> : activer les avis sur les produits.</li>
                                    <li><strong>Inventaire</strong> : gestion du stock, alertes de seuil bas, etc.</li>
                                    <li><strong>Téléchargements</strong> : pour les produits numériques, configurez les méthodes d'accès sécurisées.</li>
                                </ul>
                            </li>

                            <li>
                                <h4>Onglet « Taxe » 💸</h4>
                                <ul>
                                    <li>Visible seulement si les taxes sont activées dans l'onglet Général.</li>
                                    <li>Créez des taux de taxes par région, pays ou code postal.</li>
                                    <li>Définissez si les prix incluent ou non les taxes.</li>
                                </ul>
                            </li>

                            <li>
                                <h4>Onglet « Expédition » 📦</h4>
                                <ul>
                                    <li>Ajoutez des zones de livraison (ex. : Canada, États-Unis).</li>
                                    <li>Associez des méthodes : tarif fixe, livraison gratuite, cueillette, etc.</li>
                                    <li>Définissez les classes de livraison pour les produits particuliers.</li>
                                </ul>
                            </li>

                            <li>
                                <h4>Onglet « Paiements » 💳</h4>
                                <ul>
                                    <li>Activez ou désactivez les méthodes de paiement disponibles (carte, PayPal, virement, chèque, etc.).</li>
                                    <li>Chaque méthode peut être configurée individuellement (ex. : courriels, instructions, identifiants).</li>
                                </ul>
                            </li>

                            <li>
                                <h4>Onglet « Comptes et confidentialité » 🔐</h4>
                                <ul>
                                    <li>Gérez la création de comptes clients.</li>
                                    <li>Contrôlez l'accès invité ou obligatoire.</li>
                                    <li>Paramétrez les règles liées à la protection des données (RGPD).</li>
                                </ul>
                            </li>

                            <li>
                                <h4>Onglet « Courriels » 📬</h4>
                                <ul>
                                    <li>Personnalisez les notifications automatiques envoyées (nouvelle commande, confirmation, etc.).</li>
                                    <li>Modifiez l'adresse d'expédition, les couleurs, les entêtes et pieds de page des courriels.</li>
                                    <li>Activez ou désactivez certaines notifications selon vos besoins.</li>
                                </ul>
                            </li>

                            <li>
                                <h4>Onglet « Intégration » 🔗</h4>
                                <ul>
                                    <li>Principalement utilisé pour intégrer des services tiers (par ex. : services de géolocalisation).</li>
                                    <li>Peu utilisé pour une boutique standard.</li>
                                </ul>
                            </li>

                            <li>
                                <h4>Onglet « Visibilité du site » 👁️</h4>
                                <ul>
                                    <li>Détermine si votre boutique est visible par les moteurs de recherche.</li>
                                    <li>Dans <strong>Réglages → Lecture</strong> de WordPress, assurez-vous que l'indexation est activée si votre site est en production.</li>
                                    <li>Certains outils SEO ou plugins peuvent aussi influer sur cette visibilité.</li>
                                </ul>
                            </li>

                            <li>
                                <h4>Onglet « Avancé » 🧰</h4>
                                <ul>
                                    <li>Personnalisez les pages essentielles (panier, commande, mon compte).</li>
                                    <li>Ajoutez des points de terminaison pour les URL de compte client.</li>
                                    <li>Configurez les API ou Webhooks pour les développeurs.</li>
                                </ul>
                            </li>

                            <li>
                                <h4>Onglet « Multi-Currency » 💱</h4>
                                <ul>
                                    <li>Disponible si vous utilisez une extension comme WooCommerce Multi-Currency ou WPML.</li>
                                    <li>Permet d'activer plusieurs devises et de définir les taux de change manuellement ou automatiquement.</li>
                                    <li>Options pour l'affichage des devises, les arrondis, et la sélection automatique selon la localisation du client.</li>
                                </ul>
                            </li>

                        </ol>
                        <p>Pour des informations plus approfondies, consultez la <a href="https://woocommerce.com/documentation/documentation-en-francais/" target="_blank">documentation officielle de WooCommerce</a>.</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="accordion">
            <a href="#" class="aypq-guide__title accordion__toggler" data-target="#accordion-content-2">
                Référencement (SEO)
            </a>
            <div class="aypq-guide__content accordion__content" id="accordion-content-2">
                <h3>🎯 Pourquoi modifier le SEO?</h3>
                <p>Améliorer le SEO (référencement) aide votre page à mieux apparaître dans les résultats de recherche sur Google.</p>
                <h3>🛠️ Où faire les modifications?</h3>
                <p>Quand vous modifiez une page ou un produit, descendez un peu jusqu'à voir une boîte appelée « SEO Settings ».</p>
                <p>Vous verrez trois onglets :</p>
                <ul>
                    <li><em>General</em> (Général)</li>
                    <li><em>Social</em> (Réseaux sociaux)</li>
                    <li><em>Visibility</em> (Visibilité)</li>
                </ul>

                <div class="accordion lvl-2">
                    <a href="#" class="aypq-guide__title accordion__toggler" data-target="#accordion-content-2-1">
                        <span>Onglet <em>General</em></span>
                    </a>
                    <div class="aypq-guide__content accordion__content" id="accordion-content-2-1">
                        <p><?php aypq_get_user_guide_image( 'user-guide-seo-general.png' ); ?></p>
                        <p>Les champs <em>Meta Title</em> et <em>Meta Description</em> sont indispensables pour l'optimisation SEO.</p>
                        <ol>
                            <li>
                                <h5><em>Meta Title</em></h5>
                                <p>C'est le titre qui s'affiche dans Google. Il doit être court, clair et contenir des mots-clés importants.</p>
                                <p>Exemple : <em>« L'atelier Yamachiche P.Q. – Meubles sur mesure »</em></p>
                                <p>Essayez de <strong>ne pas dépasser 60 caractères</strong>. Le compteur vous aide.</p>
                            </li>
                            <li>
                                <h5><em>Meta Description</em></h5>
                                <p>C'est le texte sous le titre dans les résultats de Google. Résumez clairement ce que l'on trouvera sur la page. Utilisez un ton humain et engageant.</p>
                                <p>Exemple : <em>« Menuisier passionné, Jean Noël crée des meubles durables à Yamachiche. »</em></p>
                                <p>Essayez de rester <strong>sous 160 caractères</strong> pour que tout s'affiche.</p>
                            </li>
                        </ol>                        
                        <h3>💡 Astuces simples</h3>
                        <ul>
                            <li>Écrivez comme si vous parliez à un visiteur.</li>
                            <li>Évitez les majuscules excessives. </li>
                            <li>Pas besoin d'entrer trop de détails, juste l'essentiel. </li>
                            <li>Google peut parfois modifier le titre ou la description, mais vos infos servent de base.</li> </li>
                        </ul>
                    </div>
                </div>

                <div class="accordion lvl-2">
                    <a href="#" class="aypq-guide__title accordion__toggler" data-target="#accordion-content-2-2">
                        <span>Onglet <em>Social</em></span>
                    </a>
                    <div class="aypq-guide__content accordion__content" id="accordion-content-2-2">
                        <p><?php aypq_get_user_guide_image( 'user-guide-seo-social.png' ); ?></p>
                        <p>C'est ici que vous pouvez <strong>personnaliser l'aperçu</strong> de la page lorsqu'elle est partagée sur les réseaux sociaux comme Facebook ou X (Twitter).</p>
                        <ol>
                            <li>
                                <h5><em>Social Title</em></h5>
                                <p>Il peut être identique au titre SEO, ou plus accrocheur (environ 60 caractères max).</p>
                                <p>Exemple : <em>« Découvrez les meubles uniques de Jean Noël »</em></p>
                                <p>Par défaut, ce champ utilisera le contenu du <em>Meta Title</em> dans l'onglet <em>General</em>.</p>
                            </li>
                            <li>
                                <h5><em>Social Description</em></h5>
                                <p>Résumez ce qu'on va découvrir avec un ton simple, humain et engageant (environ 60 caractères max).</p>
                                <p>Exemple : <em>« Jean Noël crée des meubles durables en bois massif, faits à la main à Yamachiche. »</em></p>
                                <p>Par défaut, ce champ utilisera le contenu du <em>Meta Description</em> dans l'onglet <em>General</em>.</p>
                            </li>
                            <li>
                                <h5><em>Social Image</em></h5>
                                <p>C'est l'image qui s'affiche dans l'aperçu.</p>
                                <p>Choisissez une image claire, de bonne qualité (format recommandé : 1200 x 630 px).</p>
                                <p>Cliquez sur le bouton pour téléverser une image personnalisée si vous voulez remplacer l'image par défaut.</p>
                                <p><strong>IMPORTANT</strong>&nbsp;: Compressez vos images avant de les importer sur le site. Il existe plusieurs outils pour cela, notamment <a href="https://compressor.io/" target="_blank">Compressor.io</a> ou <a href="https://tinypng.com/" target="_blank">TinyPNG</a>.</p>
                            </li>
                        </ol>
                    </div>
                </div>

                <div class="accordion lvl-2">
                    <a href="#" class="aypq-guide__title accordion__toggler" data-target="#accordion-content-2-3">
                        <span>Onglet <em>Visibility</em></span>
                    </a>
                    <div class="aypq-guide__content accordion__content" id="accordion-content-2-3">
                        <p><?php aypq_get_user_guide_image( 'user-guide-seo-visibility.png' ); ?></p>
                        <p>C'est ici que vous choisissez si Google et les autres moteurs peuvent <strong>voir</strong>, <strong>indexer</strong> et <strong>suivre</strong> votre page ou produit.</p>
                        <ol>
                            <li>
                                <strong><em>Canonical URL</em> (URL canonique) 🧭</strong>  
                                <p>Le but l'URL canonique est d'éviter le contenu dupliqué aux yeux de Google. Ce champ vous permet d'indiquer l'URL principale d'une page si le contenu existe ailleurs (ou est très similaire).</p>
                                <ul>
                                    <li>Si le champ est vide, l'URL actuelle est considérée comme canonique.</li>
                                    <li>Si vous copiez un texte déjà publié ailleurs, indiquez l'URL originale ici.</li>
                                </ul>
                                <p>Exemple : Vous publiez une nouvelle version d'un article déjà en ligne sur un autre site → indiquez l'URL de la version originale.</p>
                            </li>
                            <li>
                                <h5><em>Robots Meta Settings</em> 🤖</h5> 
                                <p>Ces options permettent de dire aux moteurs de recherche <strong>quoi faire avec la page</strong>.</p>
                                <h4>2.1. <em>Indexing</em></h4>
                                <ol>
                                    <li>✅ <em>Index</em> : La page peut apparaître dans les résultats de recherche.</li>
                                    <li>🚫 <em>Noindex</em> : La page ne sera pas indexée (utile pour les pages internes, de test, ou sans valeur SEO.)</li>
                                </ol>
                                <p>Utile pour les pages internes, de test, ou sans valeur SEO.</p>
                                <h4>2.2. <em>Link following</em></h4>
                                <ol>
                                    <li>✅ <em>Follow</em> : Google suivra les liens presents sur la page.</li>
                                    <li>🚫 <em>Nofollow</em> : Google ignorera les liens de cette page.</li>
                                </ol>
                                <p>Gardez <em>Follow</em> activé, sauf si vous ne voulez pas passer de «&nbsp;crédit SEO&nbsp;» aux liens de la page.</p>
                                <h4>2.3. <em>Archiving</em></h4>
                                <ol>
                                    <li>✅ <em>Archive</em> : Autorise les moteurs à garder une copie dans leur cache.</li>
                                    <li>🚫 <em>Noarchive </em> : Empêche l'enregistrement dans le cache.</li>
                                </ol>
                                <p>Rarement modifié. Vous pouvez cocher <em>Noarchive</em> si vous ne voulez pas que la version enregistrée de Google soit visible.</p>
                            </li>
                            <li>
                                <h5><em>Archive Settings</em> 🗂️</h5> 
                                <p>S'applique aux types de contenu comme les articles, les auteurs, les catégories, etc.</p>
                                <p>Permet de désactiver l'affichage de cette page dans les pages d'archives (ex. : « tous les articles de cette catégorie », « contenu d'un auteur », etc.).</p>
                                <p>Utile si vous ne voulez pas que cette page apparaisse dans les listes automatiques du site.</p>
                            </li>
                            <li>
                                <h5><em>301 Redirect URL</em> 🔁</h5> 
                                <p>But : Rediriger définitivement cette page vers une autre.</p>
                                <p>Entrez une URL ici pour que les visiteurs (et Google) soient automatiquement redirigés vers cette nouvelle adresse. Le code 301 signifie que la redirection est permanente (et que Google doit transférer la valeur SEO).</p>
                                <p>Exemple : Vous supprimez une page, mais le contenu a été déplacé ailleurs → indiquez la nouvelle URL ici.</p>
                            </li>
                        </ol>
                    </div>
                </div>
                <p>N'oubliez pas d'enregistrer vos modifications en cliquant sur le bouton <?php aypq_get_user_guide_image( 'user-guide-button-update.png' ); ?> en haut à droite.</p>
            </div>
        </div>

    </div>

</div>
