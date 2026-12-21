<!doctype html>
<html lang="en-us" class="pf-theme-dark">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Full Maturity Assessment</title>
  <link rel="icon" type="image/svg+xml" href="favicon.svg">
  <link rel="alternate icon" href="favicon.ico">
  <link rel="stylesheet" href="css/bootstrap.min.css">
  <link rel="stylesheet" href="css/style.css">
  <link rel="stylesheet" href="css/tab-dark.css">
  <link rel="stylesheet" href="css/patternfly.css">
  <link rel="stylesheet" href="css/patternfly-addons.css">

  <script src="js/jquery-3.6.0.min.js"></script>
  <link rel="stylesheet" href="css/fontawesome/all.min.css">
  <script src="js/security-utils.js"></script>

  <style>
    body {
      background-color: #151515 !important;
      color: #ccc !important;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
    }

    .pf-c-page__header {
      padding-top: 1.5rem;
      padding-bottom: 1.5rem;
      background: #1a1a1a;
      border-bottom: 1px solid #444;
    }

    .pf-c-page__header-tools button {
      margin-right: 1rem;
      background: #0d60f8;
      color: #fff;
      border: none;
      padding: 0.75rem 1.5rem;
      border-radius: 4px;
      cursor: pointer;
      font-size: 1rem;
      font-weight: 500;
      transition: all 0.3s ease;
    }

    .pf-c-page__header-tools button:hover {
      background: #0a4fc5;
      transform: translateY(-2px);
      box-shadow: 0 4px 12px rgba(13, 96, 248, 0.4);
    }

    .container {
      max-width: 1400px;
      margin: 2rem auto;
      padding: 0 2rem;
      flex: 1;
    }

    .page-title {
      text-align: center;
      margin-bottom: 1rem;
    }

    .page-title h1 {
      color: #9ec7fc;
      font-size: 2rem;
      font-weight: 600;
      margin: 0 0 0.5rem 0;
    }

    .page-title p {
      color: #999;
      font-size: 1.1rem;
      margin: 0;
    }

    .assessment-selector-container {
      background: #2a2a2a;
      border: 1px solid #444;
      border-radius: 8px;
      padding: 2rem;
    }

    .maturity-landing-content {
      display: grid;
      grid-template-columns: 1fr 1fr 1fr;
      gap: 2rem;
      margin-top: 1.5rem;
    }

    .maturity-selection-col,
    .maturity-weights-col,
    .maturity-levels-col {
      background: #1f1f1f;
      border: 1px solid #444;
      border-radius: 8px;
      padding: 1.5rem;
    }

    .maturity-selector-group {
      margin-bottom: 1rem;
    }

    .maturity-selector-group label {
      display: block;
      color: #9ec7fc;
      font-weight: 600;
      margin-bottom: 0.5rem;
    }

    .maturity-selector-group label i {
      color: #0d60f8;
      margin-right: 0.5rem;
    }

    .profile-dropdown {
      width: 100%;
      padding: 0.75rem;
      background: #2a2a2a;
      border: 1px solid #444;
      border-radius: 4px;
      color: #fff;
      font-size: 1rem;
      cursor: pointer;
      transition: all 0.2s ease;
    }

    .profile-dropdown:hover {
      border-color: #0d60f8;
    }

    .profile-dropdown:focus {
      outline: none;
      border-color: #0d60f8;
      box-shadow: 0 0 0 2px rgba(13, 96, 248, 0.2);
    }

    .maturity-profile-description {
      margin-top: 1.5rem;
      padding: 1rem;
      background: #1a1a1a;
      border-left: 3px solid #0d60f8;
      border-radius: 4px;
      color: #ccc;
      font-size: 0.9rem;
      line-height: 1.5;
    }

    .maturity-profile-description i {
      color: #0d60f8;
      margin-right: 0.5rem;
    }

    .weights-display h3,
    .maturity-levels-display h3 {
      color: #9ec7fc;
      font-size: 1.1rem;
      font-weight: 600;
      margin: 0 0 1.5rem 0;
      display: flex;
      align-items: center;
      gap: 0.5rem;
    }

    .weights-display h3 i,
    .maturity-levels-display h3 i {
      color: #0d60f8;
    }

    .weight-item {
      display: flex;
      align-items: center;
      gap: 1rem;
      margin-bottom: 1rem;
    }

    .weight-domain {
      color: #ccc;
      font-size: 0.875rem;
      width: 160px;
      min-width: 160px;
      max-width: 160px;
      flex-shrink: 0;
      text-align: left;
      line-height: 1.3;
    }

    .weight-bar-container {
      flex: 1;
      height: 20px;
      background: #1a1a1a;
      border-radius: 4px;
      overflow: hidden;
      border: 1px solid #444;
    }

    .weight-bar {
      height: 100%;
      background: linear-gradient(90deg, #0d60f8 0%, #12bbd4 100%);
      transition: width 0.3s ease;
      border-radius: 3px;
    }

    .weight-bar.weight-high {
      background: linear-gradient(90deg, #f0ab00 0%, #c58c00 100%);
    }

    .weight-value {
      color: #fff;
      font-size: 0.875rem;
      font-weight: 600;
      min-width: 40px;
      text-align: right;
    }

    .weight-value.weight-high {
      color: #f0ab00;
    }

    /* Custom weight slider */
    .weight-slider {
      width: 100%;
      height: 6px;
      border-radius: 3px;
      background: #1a1a1a;
      outline: none;
      margin-top: 0.25rem;
      cursor: pointer;
      -webkit-appearance: none;
      appearance: none;
    }

    .weight-slider::-webkit-slider-thumb {
      -webkit-appearance: none;
      appearance: none;
      width: 16px;
      height: 16px;
      border-radius: 50%;
      background: #0d60f8;
      cursor: pointer;
      transition: all 0.2s;
    }

    .weight-slider::-webkit-slider-thumb:hover {
      background: #0a4fc5;
      transform: scale(1.1);
    }

    .weight-slider::-moz-range-thumb {
      width: 16px;
      height: 16px;
      border-radius: 50%;
      background: #0d60f8;
      cursor: pointer;
      border: none;
      transition: all 0.2s;
    }

    .weight-slider::-moz-range-thumb:hover {
      background: #0a4fc5;
      transform: scale(1.1);
    }

    .weight-item {
      position: relative;
    }

    .maturity-level-item {
      padding: 0.75rem;
      margin-bottom: 0.75rem;
      border-radius: 6px;
      border-left: 4px solid;
    }

    .maturity-level-item:last-child {
      margin-bottom: 0;
    }

    .maturity-level-item.level-initial {
      background: rgba(201, 25, 11, 0.15);
      border-color: #c9190b;
    }

    .maturity-level-item.level-managed {
      background: rgba(236, 122, 8, 0.15);
      border-color: #ec7a08;
    }

    .maturity-level-item.level-defined {
      background: rgba(255, 193, 7, 0.15);
      border-color: #ffc107;
    }

    .maturity-level-item.level-quantitative {
      background: rgba(139, 195, 74, 0.15);
      border-color: #8bc34a;
    }

    .maturity-level-item.level-optimizing {
      background: rgba(42, 170, 4, 0.15);
      border-color: #2aaa04;
    }

    .maturity-level-name {
      color: #fff;
      font-weight: 600;
      font-size: 0.95rem;
      margin-bottom: 0.25rem;
      display: flex;
      align-items: center;
      gap: 0.5rem;
    }

    .maturity-level-name i {
      font-size: 0.875rem;
    }

    .maturity-level-range {
      color: #999;
      font-weight: 400;
      font-size: 0.85rem;
      margin-left: auto;
    }

    .maturity-level-desc {
      color: #fff;
      font-size: 0.85rem;
      margin-left: 1.875rem;
    }

    .start-assessment-btn {
      width: 100%;
      padding: 1rem 2rem;
      background: #0d60f8;
      color: #fff;
      border: none;
      border-radius: 4px;
      font-size: 1.1rem;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.3s ease;
      margin-top: 1.5rem;
    }

    .start-assessment-btn:hover {
      background: #0a4fc5;
      transform: translateY(-2px);
      box-shadow: 0 4px 12px rgba(13, 96, 248, 0.4);
    }

    .random-test-btn:hover {
      background: #51575e !important;
      transform: translateY(-2px);
      box-shadow: 0 4px 12px rgba(106, 110, 115, 0.4);
    }

    .start-assessment-btn i {
      margin-right: 0.5rem;
    }

    @media (max-width: 1200px) {
      .maturity-landing-content {
        grid-template-columns: 1fr;
        gap: 1.5rem;
      }
    }
  </style>
</head>

<body>
  <header class="pf-c-page__header">
    <div class="pf-c-page__header-brand">
      <div class="pf-c-page__header-brand-toggle"></div>
    </div>
    <div class="pf-c-page__header-tools">
      <div class="widget">
        <a href="index.php"><button><i class="fa fa-home"></i> Home</button></a>
        <a href="facilitator-guide.php" target="_blank"><button><i class="fa fa-book-open"></i> Enablement Guides</button></a>
        <a href="import-results.php"><button><i class="fa fa-upload"></i> Import Results</button></a>
        <a href="profile-admin.php"><button><i class="fa fa-cog"></i> Manage Profiles</button></a>
      </div>
    </div>
  </header>

  <div class="container">
    <div class="page-title">
      <h1>
        <i class="fa-solid fa-chart-line"></i> Full Maturity Assessment
      </h1>
    </div>

    <?php
    require_once __DIR__ . '/includes/Security.php';
    require_once __DIR__ . '/includes/Config.php';

    // Load LOB weights
    $lobWeights = require_once __DIR__ . '/lob-weights.php';
    $enabledProfiles = Config::getEnabledProfiles();
    $lobOptions = Config::LOB_OPTIONS;

    // Get domain names for each profile dynamically
    $profileDomains = [];

    // Digital Sovereignty domains (reorganized: 4 main + 1 cross-cutting)
    // Note: Open Source is now a sub-pillar of Technical Sovereignty
    // Note: Managed Services is now a sub-pillar of Operational Sovereignty
    $profileDomains['DigitalSovereignty'] = ['Data Sovereignty', 'Technical Sovereignty', 'Operational Sovereignty', 'Assurance Sovereignty', 'Executive Oversight'];

    // AI Sovereignty domains
    $profileDomains['AISovereignty'] = ['AI Data Sovereignty', 'AI Model Sovereignty', 'AI Infrastructure Sovereignty', 'AI Supply Chain Sovereignty', 'AI Governance & Compliance', 'AI Operations Sovereignty', 'AI Innovation Sovereignty'];

    // Security domains - load from controls file
    $securityControlsFile = Security::getControlsFilePath('Security');
    $securityJson = Security::loadJSON($securityControlsFile);
    if ($securityJson !== null) {
        $profileDomains['Security'] = [];
        foreach ($securityJson as $key => $value) {
            if (strpos($key, 'Domain-') === 0 && isset($value['title'])) {
                $profileDomains['Security'][] = $value['title'];
            }
        }
    }

    // Secure by Design & Secure by Default domains - load from controls file
    $secureDefaultControlsFile = Security::getControlsFilePath('SecureDefault');
    $secureDefaultJson = Security::loadJSON($secureDefaultControlsFile);
    if ($secureDefaultJson !== null) {
        $profileDomains['SecureDefault'] = [];
        foreach ($secureDefaultJson as $key => $value) {
            if (strpos($key, 'Domain-') === 0 && isset($value['title'])) {
                $profileDomains['SecureDefault'][] = $value['title'];
            }
        }
    }

    // Use Digital Sovereignty as default for initial page load
    $domainNames = $profileDomains['DigitalSovereignty'];
    ?>

    <div class="assessment-selector-container">
      <div class="maturity-landing-content">
        <!-- Left: Profile & LOB Selection -->
        <div class="maturity-selection-col">
          <div class="maturity-selector-group">
            <label for="maturity-profile-select">
              <i class="fa-solid fa-clipboard-check"></i> Assessment Type:
            </label>
            <select id="maturity-profile-select" class="profile-dropdown">
              <?php
              // Display in specific order: Digital Sovereignty first, AI Sovereignty, Secure by Design & Default, then Security
              $profileOrder = ['DigitalSovereignty', 'AISovereignty', 'SecureDefault', 'Security'];
              foreach ($profileOrder as $profileKey):
                if (isset($enabledProfiles[$profileKey])):
                  $profileData = $enabledProfiles[$profileKey];
              ?>
                <option value="<?php echo htmlspecialchars($profileKey); ?>">
                  <?php echo htmlspecialchars($profileData['display_name']); ?>
                </option>
              <?php
                endif;
              endforeach;
              ?>
            </select>
          </div>

          <div class="maturity-selector-group" style="margin-top: 1rem;">
            <label for="maturity-lob-select">
              <i class="fa-solid fa-layer-group"></i> Your Industry:
            </label>
            <select id="maturity-lob-select" class="profile-dropdown">
              <option value="Balanced">Balanced (Equal Priority)</option>
              <?php foreach ($lobOptions as $lobKey => $lobName): ?>
                <?php if ($lobKey !== 'Other'): ?>
                  <option value="<?php echo htmlspecialchars($lobKey); ?>">
                    <?php echo htmlspecialchars($lobName); ?>
                  </option>
                <?php endif; ?>
              <?php endforeach; ?>
              <option value="Other">Other</option>
              <option value="Custom">Custom Weighting</option>
            </select>
          </div>

          <div class="maturity-profile-description" id="maturity-profile-description">
            <i class="fa-solid fa-balance-scale"></i>
            <span id="maturity-profile-description-text">
              Equal weighting across all security domains
            </span>
          </div>

          <div class="maturity-selector-group" style="margin-top: 1.5rem;">
            <label>
              <i class="fa-solid fa-shield-halved"></i> Compliance Frameworks (optional):
            </label>
            <div style="margin-top: 0.75rem; padding: 1rem; background: #1a1a1a; border: 1px solid #444; border-radius: 4px; display: grid; grid-template-columns: repeat(2, 1fr); gap: 0.75rem;">
              <?php
              // Load compliance frameworks
              $jsonFrameworks = Security::loadJSON(__DIR__ . '/compliance.json');
              foreach ($jsonFrameworks as $framework):
              ?>
                <label for="framework-<?php echo htmlspecialchars($framework['name']); ?>"
                       style="display: flex; align-items: center; color: #ccc; font-size: 0.9rem; font-weight: normal; cursor: pointer;">
                  <input type="checkbox"
                         id="framework-<?php echo htmlspecialchars($framework['name']); ?>"
                         name="framework[]"
                         value="<?php echo htmlspecialchars($framework['name']); ?>"
                         style="margin-right: 0.5rem; cursor: pointer;">
                  <span><?php echo htmlspecialchars($framework['name']); ?></span>
                </label>
              <?php endforeach; ?>
            </div>
          </div>

          <button id="maturity-start-btn" class="start-assessment-btn">
            <i class="fa-solid fa-rocket"></i> Start Assessment
          </button>
        </div>

        <!-- Middle: Domain Weights -->
        <div class="maturity-weights-col">
          <div class="weights-display">
            <h3>
              <i class="fa-solid fa-chart-bar"></i> Domain Weighting
            </h3>
            <div id="maturity-weights-container">
              <?php foreach ($domainNames as $domain): ?>
                <div class="weight-item" data-domain="<?php echo htmlspecialchars($domain); ?>">
                  <span class="weight-domain"><?php echo htmlspecialchars($domain); ?></span>
                  <div class="weight-bar-container">
                    <div class="weight-bar" id="maturity-weight-bar-<?php echo htmlspecialchars(str_replace(' ', '-', $domain)); ?>" style="width: 50%;"></div>
                  </div>
                  <span class="weight-value" id="maturity-weight-value-<?php echo htmlspecialchars(str_replace(' ', '-', $domain)); ?>">1.0×</span>
                  <!-- Custom weight slider (hidden by default) -->
                  <input type="range"
                         class="weight-slider"
                         id="maturity-weight-slider-<?php echo htmlspecialchars(str_replace(' ', '-', $domain)); ?>"
                         min="1.0"
                         max="2.0"
                         step="0.1"
                         value="1.0"
                         style="display: none;"
                         data-domain="<?php echo htmlspecialchars($domain); ?>">
                </div>
              <?php endforeach; ?>
            </div>

            <!-- Random Test Results Button -->
            <button id="maturity-random-test-btn" class="random-test-btn" style="margin-top: 1.5rem; width: 100%; padding: 0.75rem 1.5rem; background: #6a6e73; color: #fff; border: none; border-radius: 4px; cursor: pointer; font-size: 0.95rem; transition: all 0.3s ease;">
              <i class="fa-solid fa-flask"></i> Create Random Results
            </button>
          </div>
        </div>

        <!-- Right: Maturity Levels -->
        <div class="maturity-levels-col">
          <div class="maturity-levels-display">
            <h3>
              <i class="fa-solid fa-layer-group"></i> 5-Level Maturity Model
            </h3>

            <div class="maturity-level-item level-initial">
              <div class="maturity-level-name">
                <i class="fa-solid fa-circle-exclamation"></i>
                Initial
                <span class="maturity-level-range">(0-20%)</span>
              </div>
              <div class="maturity-level-desc">Unpredictable, reactive</div>
            </div>

            <div class="maturity-level-item level-managed">
              <div class="maturity-level-name">
                <i class="fa-solid fa-clipboard-list"></i>
                Managed
                <span class="maturity-level-range">(21-40%)</span>
              </div>
              <div class="maturity-level-desc">Planned, basic controls</div>
            </div>

            <div class="maturity-level-item level-defined">
              <div class="maturity-level-name">
                <i class="fa-solid fa-sitemap"></i>
                Defined
                <span class="maturity-level-range">(41-60%)</span>
              </div>
              <div class="maturity-level-desc">Standardized, documented</div>
            </div>

            <div class="maturity-level-item level-quantitative">
              <div class="maturity-level-name">
                <i class="fa-solid fa-chart-line"></i>
                Quantitatively Managed
                <span class="maturity-level-range">(61-80%)</span>
              </div>
              <div class="maturity-level-desc">Measured, controlled</div>
            </div>

            <div class="maturity-level-item level-optimizing">
              <div class="maturity-level-name">
                <i class="fa-solid fa-rocket"></i>
                Optimizing
                <span class="maturity-level-range">(81-100%)</span>
              </div>
              <div class="maturity-level-desc">Continuous improvement</div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <script type="text/javascript">
  (function() {
    // Embed LOB weights data
    const lobWeightsData = <?php echo json_encode($lobWeights); ?>;

    // Profile to control file mapping
    const profileControlsMap = <?php echo json_encode($profileDomains); ?>;

    // Icons for each LOB
    const lobIcons = {
      'Balanced': 'fa-balance-scale',
      'Finance': 'fa-building-columns',
      'Healthcare': 'fa-heart-pulse',
      'Government': 'fa-landmark',
      'Manufacturing': 'fa-industry',
      'Telecommunications': 'fa-tower-cell',
      'Other': 'fa-building',
      'Custom': 'fa-sliders'
    };

    // Store custom weights
    let customWeights = {};

    // Update weights display based on selected profile and LOB
    function updateMaturityWeights() {
      const profileSelect = document.getElementById('maturity-profile-select');
      const lobSelect = document.getElementById('maturity-lob-select');
      const descriptionText = document.getElementById('maturity-profile-description-text');
      const descriptionContainer = document.getElementById('maturity-profile-description');

      if (!profileSelect || !lobSelect) return;

      const selectedProfile = profileSelect.value;
      const selectedLob = lobSelect.value;

      // Handle custom weighting mode
      if (selectedLob === 'Custom') {
        descriptionContainer.innerHTML = '<i class="fa-solid fa-sliders"></i><span id="maturity-profile-description-text">Adjust domain weights below using the sliders. Higher weights indicate greater priority.</span>';

        // Show sliders, hide normal display
        const domainNames = profileControlsMap[selectedProfile] || [];
        domainNames.forEach(function(domain) {
          const domainId = domain.replace(/\s+/g, '-');
          const sliderId = 'maturity-weight-slider-' + domainId;
          const slider = document.getElementById(sliderId);

          if (slider) {
            slider.style.display = 'block';

            // Initialize custom weight if not set
            if (!customWeights[selectedProfile]) {
              customWeights[selectedProfile] = {};
            }
            if (!customWeights[selectedProfile][domain]) {
              customWeights[selectedProfile][domain] = 1.0;
            }

            slider.value = customWeights[selectedProfile][domain];
            updateWeightDisplay(domain, customWeights[selectedProfile][domain]);
          }
        });

        return;
      }

      // Hide all sliders for non-custom modes
      const allSliders = document.querySelectorAll('.weight-slider');
      allSliders.forEach(function(slider) {
        slider.style.display = 'none';
      });

      // Get weights for this profile and LOB
      const profileWeights = lobWeightsData[selectedProfile];
      if (!profileWeights || !profileWeights[selectedLob]) {
        console.error('No weights found for profile:', selectedProfile, 'LOB:', selectedLob);
        return;
      }

      const lobData = profileWeights[selectedLob];
      const weights = lobData.weights;

      // Update profile description (XSS-safe with DOM manipulation)
      const iconName = lobIcons[selectedLob] || 'building';
      const safeIcon = SecurityUtils.sanitizeIconName(iconName, 'building');

      // Create icon element safely
      const iconElement = document.createElement('i');
      iconElement.className = 'fa-solid fa-' + safeIcon;

      // Create description span safely
      const descSpan = document.createElement('span');
      descSpan.id = 'maturity-profile-description-text';
      descSpan.textContent = lobData.description || '';

      // Clear and append safely
      descriptionContainer.innerHTML = '';
      descriptionContainer.appendChild(iconElement);
      descriptionContainer.appendChild(descSpan);

      // Get domain names for this profile
      const domainNames = profileControlsMap[selectedProfile] || [];

      // Update weight bars
      domainNames.forEach(function(domain) {
        const weight = weights[domain] || 1.0;
        updateWeightDisplay(domain, weight);
      });
    }

    // Helper function to update weight display
    function updateWeightDisplay(domain, weight) {
      const barId = 'maturity-weight-bar-' + domain.replace(/\s+/g, '-');
      const valueId = 'maturity-weight-value-' + domain.replace(/\s+/g, '-');

      const barElement = document.getElementById(barId);
      const valueElement = document.getElementById(valueId);

      if (barElement && valueElement) {
        // Calculate width percentage (1.0 = 50%, 2.0 = 100%)
        const widthPercent = ((weight - 1.0) / 1.0) * 50 + 50;
        barElement.style.width = widthPercent + '%';

        // Add/remove high weight class
        if (weight >= 1.5) {
          barElement.classList.add('weight-high');
          valueElement.classList.add('weight-high');
        } else {
          barElement.classList.remove('weight-high');
          valueElement.classList.remove('weight-high');
        }

        // Update weight value text
        valueElement.textContent = weight.toFixed(1) + '×';
      }
    }

    // Rebuild weight display when profile changes (domains differ between profiles)
    function rebuildWeightDisplay() {
      const profileSelect = document.getElementById('maturity-profile-select');
      const lobSelect = document.getElementById('maturity-lob-select');
      const container = document.getElementById('maturity-weights-container');

      if (!profileSelect || !container) return;

      const selectedProfile = profileSelect.value;
      const selectedLob = lobSelect.value;
      const domainNames = profileControlsMap[selectedProfile] || [];

      // Get weights for initial display
      const profileWeights = lobWeightsData[selectedProfile];
      const weights = profileWeights && profileWeights[selectedLob] ? profileWeights[selectedLob].weights : {};

      // Clear and rebuild
      container.innerHTML = '';

      domainNames.forEach(function(domain) {
        const weight = weights[domain] || 1.0;
        // Sanitize domain ID to prevent XSS
        const domainId = SecurityUtils.sanitizeDomainId(domain);
        const widthPercent = SecurityUtils.sanitizePercent(((weight - 1.0) / 1.0) * 50 + 50);
        const highWeightClass = weight >= 1.5 ? 'weight-high' : '';
        const safeHighWeightClass = SecurityUtils.sanitizeCssClass(highWeightClass);

        // Create weight item container
        const weightItem = document.createElement('div');
        weightItem.className = 'weight-item';
        weightItem.setAttribute('data-domain', domain);

        // Create domain name span (safe - uses textContent)
        const domainSpan = document.createElement('span');
        domainSpan.className = 'weight-domain';
        domainSpan.textContent = domain;

        // Create weight bar container
        const barContainer = document.createElement('div');
        barContainer.className = 'weight-bar-container';

        // Create weight bar
        const weightBar = document.createElement('div');
        weightBar.className = 'weight-bar ' + safeHighWeightClass;
        weightBar.id = 'maturity-weight-bar-' + domainId;
        weightBar.style.width = widthPercent + '%';

        // Create weight value span
        const valueSpan = document.createElement('span');
        valueSpan.className = 'weight-value ' + safeHighWeightClass;
        valueSpan.id = 'maturity-weight-value-' + domainId;
        valueSpan.textContent = weight.toFixed(1) + '×';

        // Create slider input
        const sliderInput = document.createElement('input');
        sliderInput.type = 'range';
        sliderInput.className = 'weight-slider';
        sliderInput.id = 'maturity-weight-slider-' + domainId;
        sliderInput.min = '1.0';
        sliderInput.max = '2.0';
        sliderInput.step = '0.1';
        sliderInput.value = '1.0';
        sliderInput.style.display = 'none';
        sliderInput.setAttribute('data-domain', domain);

        // Assemble the DOM structure
        barContainer.appendChild(weightBar);
        weightItem.appendChild(domainSpan);
        weightItem.appendChild(barContainer);
        weightItem.appendChild(valueSpan);
        weightItem.appendChild(sliderInput);

        container.appendChild(weightItem);
      });

      // Attach slider event listeners
      attachSliderListeners();

      // Update the display
      updateMaturityWeights();
    }

    // Attach event listeners to sliders
    function attachSliderListeners() {
      const sliders = document.querySelectorAll('.weight-slider');
      sliders.forEach(function(slider) {
        slider.addEventListener('input', function() {
          const domain = this.getAttribute('data-domain');
          const weight = parseFloat(this.value);
          const profileSelect = document.getElementById('maturity-profile-select');
          const selectedProfile = profileSelect.value;

          // Store custom weight
          if (!customWeights[selectedProfile]) {
            customWeights[selectedProfile] = {};
          }
          customWeights[selectedProfile][domain] = weight;

          // Update display
          updateWeightDisplay(domain, weight);
        });
      });
    }

    // Handle "Start Assessment" button
    function handleStartAssessment() {
      const profileSelect = document.getElementById('maturity-profile-select');
      const lobSelect = document.getElementById('maturity-lob-select');

      if (!profileSelect || !lobSelect) return;

      const selectedProfile = profileSelect.value;
      const selectedLob = lobSelect.value;

      // Collect selected frameworks
      const frameworkCheckboxes = document.querySelectorAll('input[name="framework[]"]:checked');
      const selectedFrameworks = Array.from(frameworkCheckboxes).map(cb => cb.value);

      // Build URL with parameters
      let url = 'index.php?profile=' + encodeURIComponent(selectedProfile) +
                '&lob=' + encodeURIComponent(selectedLob);

      // Add framework parameters
      selectedFrameworks.forEach(function(framework) {
        url += '&framework[]=' + encodeURIComponent(framework);
      });

      // If custom weights, pass them as URL parameters
      if (selectedLob === 'Custom' && customWeights[selectedProfile]) {
        const domainNames = profileControlsMap[selectedProfile] || [];
        domainNames.forEach(function(domain) {
          const weight = customWeights[selectedProfile][domain] || 1.0;
          url += '&weight[' + encodeURIComponent(domain) + ']=' + weight.toFixed(1);
        });
      }

      // Navigate to assessment
      window.location.href = url;
    }

    // Attach event listeners when DOM is ready
    document.addEventListener('DOMContentLoaded', function() {
      const profileSelect = document.getElementById('maturity-profile-select');
      const lobSelect = document.getElementById('maturity-lob-select');
      const startBtn = document.getElementById('maturity-start-btn');

      if (profileSelect) {
        profileSelect.addEventListener('change', function() {
          rebuildWeightDisplay();
        });
      }

      if (lobSelect) {
        lobSelect.addEventListener('change', updateMaturityWeights);
      }

      if (startBtn) {
        startBtn.addEventListener('click', handleStartAssessment);
      }

      // Random test results button
      const randomTestBtn = document.getElementById('maturity-random-test-btn');
      if (randomTestBtn) {
        randomTestBtn.addEventListener('click', function() {
          const profileSelect = document.getElementById('maturity-profile-select');
          const selectedProfile = profileSelect ? profileSelect.value : 'DigitalSovereignty';
          window.location.href = 'test-random-profile.php?profile=' + selectedProfile;
        });
      }

      // Initial display
      if (profileSelect && lobSelect) {
        rebuildWeightDisplay();
      }
    });
  })();
  </script>
</body>
</html>
