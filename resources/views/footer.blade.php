<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pied de page</title>
      <style>
    body {
      margin: 0;
      font-family: 'Helvetica Neue', sans-serif;
    }

    .footer3_component {
      background-color: #4E1112;
      color: white;
    }

    .container-large {
      max-width: 1800px;
      margin: auto;
      padding: 0 20px;
    }
 
    .padding-vertical.padding-xxlarge {
      padding: 40px 0;
    }

    .padding-bottom.padding-xxlarge {
      padding-bottom: 0px;
    }

    .footer3_top-wrapper {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 40px;
    }

    .footer3_logo {
      /* max-width: 111px; */
        width: 180px;
    }

    .homepage_footer-logo-grid {
      display: flex;
      align-items: center;
      gap: 20px;
      flex-wrap: wrap;
    }

    .button.is-small {
      background-color: white;
      color: #4E1112;
      padding: 10px 20px;
      border-radius: 30px;
      text-decoration: none;
      font-size: 15px;
      transition: background 0.3s ease;
    }

    .button.is-small:hover {
      background-color: #f5f5f5;
    }

    .line-divider.is-white {
      height: 1px;
      background: white;
      opacity: 0.2;
      margin: 20px 0;
    }

    .footer3_details-wrapper .text-size-small {
      font-size: 14px;
      line-height: 1.5;
    }

    .footer3_social-list {
      display: flex;
      gap: 10px;
    }

    .footer3_social-link {
      color: white;
      font-size: 20px;
    }

    .footer3_menu-wrapper {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
      gap: 30px;
    }

    .footer3_link-list .footer3_link {
      color: white;
      font-size: 14px;
      display: block;
      margin: 6px 0;
      text-decoration: none;
    }

    .homepage_footer-link-heading-text {
      font-weight: bold;
      font-size: 16px;
      margin-bottom: 10px;
    }

    .homepage_footer-accreditation-list {
      display: flex;
      flex-direction: column;
      gap: 10px;
    }
    .footer3_bottom-wrapper {
      display: flex;
      flex-direction: column;
      align-items: center;
      text-align: center;
      gap: 10px;
      padding-top: 30px;
      margin-top: -50px;
    }

    .footer3_credit-text {
      font-size: 14px;
    }

    .footer3_legal-list {
      display: flex;
      gap: 15px;
      flex-wrap: wrap;
      justify-content: center;
    }

    .footer3_legal-link {
      font-size: 13px;
      color: white;
      text-decoration: none;
      opacity: 0.8;
    }

    .footer3_legal-link:hover {
      opacity: 1;
    }

    @media (max-width: 768px) {
      .footer3_top-wrapper {
        grid-template-columns: 1fr;
      }

      .footer3_menu-wrapper {
        grid-template-columns: 1fr;
      }

      .homepage_footer-logo-grid {
        flex-direction: column;
        align-items: flex-start;
      }

      .footer3_bottom-wrapper {
        text-align: center;
      }
    }
  </style>
</head>
<body>
<footer class="footer3_component">
    <div class="text-color-alternate" >
        <div class="">
            <div class="container-large" >
                <div class="padding-vertical padding-xxlarge">
                    <div class="padding-bottom padding-xxlarge">
                        <div class="w-layout-grid footer3_top-wrapper">
                            <div class="">
                                <div class="">
                                    <div class="">
                                        <a href="#" class="footer3_logo-link w-nav-brand">
                                            <img width="111" loading="lazy" alt="Logo" src="{{ Storage::url('photos/logo.PNG') }}" class="footer3_logo">
                                        </a>
                                        <div id="w-node-a1fadf9d-17ca-e90a-5be9-3f81f07f4567-f07f455b" class="homepage_footer-button-flex" style="margin-top:-80px">
                                            <a href="{{ route('registration.create') }}" class="button is-small w-button">Demander des informations →</a>
                                            <!-- <a href="/admissions/visit" class="button is-small w-button">Visiter →</a>
                                                 <a href="/admissions/apply" class="button is-small w-button">Postuler →</a> -->
                                        </div>
                                    </div>
                                </div>
                                <div class="margin-bottom margin-medium">
                                    <div class="line-divider is-white"></div>
                                </div>
                                <div class="margin-bottom margin-medium">
                                    <div class="footer3_details-wrapper">
                                        <div class="margin-bottom margin-small">
                                            <div class="text-size-small">
                                                Une école internationale et indépendante au Maroc.<br>
                                                Nous proposons un programme américain aux élèves âgés de 4 à 12 ans provenant de plus de 64 pays.
                                            </div>
                                        </div>
                                        <div class="margin-bottom margin-small">
                                            <div class="text-size-small">
                                                41 rue Pasteur,92210 Ain Sebaâ, Maroc:
                                                <a href="tel:+212770488221" class="text-size-small text-color-alternate">
                                                     +212 770 488 221
                                                 </a>
                                            </div>
                                            
                                        </div>
                                        
                                    </div>
                                </div>
                                <div class="margin-bottom margin-medium">
                                    <div class="w-layout-grid footer3_social-list">
                                        <!-- Les icônes sociales restent inchangées -->
                                        <a href="#" target="_blank" class="footer3_social-link w-inline-block">
                                            <!-- Facebook -->
                                            <img src="{{ Storage::url('imager/fb.png') }}" alt="" width="40px">
                                        </a>
                                        <a href="#" target="_blank" class="footer3_social-link w-inline-block">
                                            <!-- Instagram -->
                                            <img src="{{ Storage::url('imager/ins.png') }}" alt="" width="40px">
                                        </a>
                                        <a href="#" target="_blank" class="footer3_social-link w-inline-block">
                                            <!-- X -->
                                            <img src="{{ Storage::url('imager/x.png') }}" alt="" width="40px">
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <div class="w-layout-grid footer3_menu-wrapper">
                                <div class="footer3_link-list">
                                    <div class="homepage_footer-link-heading-text">Ressources</div>
                                    <a href="{{ route('contact.create') }}" class="footer3_link text-color-alternate">Contact</a>
                                    <a href="{{ route('home.create') }}" class="footer3_link text-color-alternate">À propos</a>
                                    <div class="homepage_footer-link-heading-text">Portails</div>
                                    <a href="{{ route('home.index') }}" class="footer3_link text-color-alternate">Accueil</a>
                                    <a href="{{ route('Activite') }}" class="footer3_link text-color-alternate">Activités</a>
                                </div>
                                <div class="footer3_link-list">
                                    <div class="homepage_footer-link-heading-text">Autres</div>
                                    <a href="{{ route('StudentLife') }}" class="footer3_link text-color-alternate">Vie étudiante</a>
                                </div>
                                <div class="w-layout-grid homepage_footer-accreditation-list">
                                    <img src="https://cdn.prod.website-files.com/678123b3adaf2839968fa8cf/678682799c18d1611e6eb76f_middle-states-association-commissions-on-elementary-and-secondary-schools-msa-cess-logo-vector.svg" loading="lazy" width="111" alt="MSA Accreditation">
                                    <img src="https://cdn.prod.website-files.com/678123b3adaf2839968fa8cf/6786827b6e82161d4cb5f2cf_logo-cis.svg" loading="lazy" width="Auto" height="35" alt="CIS Accreditation">
                                    <img src="https://cdn.prod.website-files.com/678123b3adaf2839968fa8cf/6786827e378a8396bbcd4ecd_ib-world.svg" loading="lazy" width="75" alt="IB World School">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="line-divider is-white" style="margin-top:-20px"></div>
                    <div class="padding-top padding-medium">
                        <div class="footer3_bottom-wrapper">
                            <div class="footer3_credit-text">© 2025 École Marocaine de Casablanca. Tous droits réservés.</div>
                            <div class="w-layout-grid footer3_legal-list">
                                <a href="/legal/web-accessibility" class="footer3_legal-link text-color-alternate">Accessibilité du site</a>
                                <a href="/legal/privacy-policy" class="footer3_legal-link text-color-alternate">Politique de confidentialité</a>
                                <a href="/legal/accreditation" class="footer3_legal-link text-color-alternate">Accréditations</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</footer>
</body>
</html>