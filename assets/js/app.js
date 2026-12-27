(() => {
  const isNepali = document.documentElement.lang === 'ne';
  const copy = (en, np) => isNepali ? np : en;

  const header = document.querySelector('.dp-header');
  if (header) {
    const updateHeader = () => header.classList.toggle('is-scrolled', window.scrollY > 8);
    window.addEventListener('scroll', updateHeader, { passive: true });
    updateHeader();
  }

  const navToggle = document.getElementById('dpNavToggle');
  const navMenu = document.getElementById('dpNavMenu');
  if (navToggle && navMenu) {
    navToggle.addEventListener('click', () => {
      const open = navMenu.classList.toggle('is-open');
      navToggle.setAttribute('aria-expanded', String(open));
    });
  }

  const premiumButton = document.getElementById('premiumButton');
  const premiumDialog = document.getElementById('premiumDialog');
  const closePremiumDialog = document.getElementById('closePremiumDialog');
  premiumButton?.addEventListener('click', () => premiumDialog?.showModal());
  closePremiumDialog?.addEventListener('click', () => premiumDialog?.close());
  premiumDialog?.addEventListener('click', (event) => {
    if (event.target === premiumDialog) premiumDialog.close();
  });

  const revealItems = document.querySelectorAll('.dp-scroll-reveal');
  if (revealItems.length && 'IntersectionObserver' in window && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
    const revealObserver = new IntersectionObserver((entries, observer) => {
      entries.forEach((entry) => {
        if (!entry.isIntersecting) return;
        entry.target.classList.add('is-visible');
        observer.unobserve(entry.target);
      });
    }, { threshold: 0.05, rootMargin: '0px 0px -4% 0px' });

    revealItems.forEach((item) => {
      item.classList.add('is-pending');
      revealObserver.observe(item);
    });
  }

  const passwordInput = document.getElementById('passwordStrengthInput');
  if (passwordInput) {
    const visibilityToggle = document.getElementById('passwordVisibilityToggle');
    const meter = document.getElementById('passwordStrengthMeter');
    const meterFill = document.getElementById('passwordStrengthFill');
    const strengthLabel = document.getElementById('passwordStrengthLabel');
    const strengthStatus = document.getElementById('passwordStrengthStatus');
    const checks = [
      { element: document.getElementById('passwordCheckLength'), test: (length, groups) => length >= 12 },
      { element: document.getElementById('passwordCheckCase'), test: (length, groups) => groups.lower && groups.upper },
      { element: document.getElementById('passwordCheckNumber'), test: (length, groups) => groups.number },
      { element: document.getElementById('passwordCheckSymbol'), test: (length, groups) => groups.symbol },
    ];

    if (meter && meterFill && strengthLabel && strengthStatus && checks.every((check) => check.element)) {
      const updatePasswordStrength = () => {
        const password = passwordInput.value;
        const length = Array.from(password).length;
        const groups = {
          lower: /\p{Ll}/u.test(password),
          upper: /\p{Lu}/u.test(password),
          number: /\p{N}/u.test(password),
          symbol: /[\p{P}\p{S}]/u.test(password),
        };
        checks.forEach((check) => check.element.classList.toggle('is-met', check.test(length, groups)));

        if (!password) {
          meter.dataset.level = 'empty';
          meter.setAttribute('aria-valuenow', '0');
          meter.setAttribute('aria-valuetext', copy('No password entered', 'पासवर्ड लेखिएको छैन'));
          meterFill.style.width = '0%';
          strengthLabel.textContent = copy('Not checked', 'जाँचिएको छैन');
          strengthStatus.textContent = copy('Type a password to see a local estimate.', 'यसै उपकरणमा अनुमान हेर्न पासवर्ड लेख्नुहोस्।');
          return;
        }

        const simplified = password.toLowerCase().replace(/[^a-z0-9]/g, '');
        const obviousPattern = /^(?:password|qwerty|letmein|welcome|admin|iloveyou|123456|111111|abc123)/.test(simplified)
          || /^(.)\1{5,}$/u.test(password);
        const points = (length >= 8 ? 1 : 0)
          + (length >= 12 ? 1 : 0)
          + (length >= 16 ? 1 : 0)
          + Object.values(groups).filter(Boolean).length;
        let level = points >= 7 ? 4 : points >= 5 ? 3 : points >= 3 ? 2 : 1;
        if (length < 8 || obviousPattern) level = 1;
        else if (length < 12) level = Math.min(level, 2);
        else if (length < 16) level = Math.min(level, 3);

        const levelName = ['empty', 'weak', 'fair', 'good', 'strong'][level];
        const levelLabel = [
          copy('Not checked', 'जाँचिएको छैन'),
          copy('Weak', 'कमजोर'),
          copy('Fair', 'ठीकै'),
          copy('Good', 'राम्रो'),
          copy('Strong', 'बलियो'),
        ][level];
        meter.dataset.level = levelName;
        meter.setAttribute('aria-valuenow', String(level));
        meter.setAttribute('aria-valuetext', levelLabel);
        meterFill.style.width = `${level * 25}%`;
        strengthLabel.textContent = levelLabel;

        if (obviousPattern) {
          strengthStatus.textContent = copy('This looks like a common or repeated pattern. Choose a unique passphrase.', 'यो सामान्य वा दोहोरिएको ढाँचा जस्तो देखिन्छ। फरक पासफ्रेज छान्नुहोस्।');
        } else if (length < 12) {
          strengthStatus.textContent = copy('Use at least 12 characters; a longer, unique passphrase is safer.', 'कम्तीमा १२ अक्षर प्रयोग गर्नुहोस्; लामो र फरक पासफ्रेज अझ सुरक्षित हुन्छ।');
        } else if (length < 16 || Object.values(groups).filter(Boolean).length < 3) {
          strengthStatus.textContent = copy('Good start. Consider 16 or more characters and keep it unique.', 'राम्रो सुरुवात। १६ वा बढी अक्षर राख्नुहोस् र पासवर्ड फरक बनाउनुहोस्।');
        } else {
          strengthStatus.textContent = copy('Good length and variety. Keep this password unique to one account.', 'लम्बाइ र विविधता राम्रो छ। यो पासवर्ड एउटै खाताका लागि मात्र प्रयोग गर्नुहोस्।');
        }
      };

      passwordInput.addEventListener('input', updatePasswordStrength);
    }
    visibilityToggle?.addEventListener('click', () => {
      const isVisible = passwordInput.type === 'password';
      passwordInput.type = isVisible ? 'text' : 'password';
      visibilityToggle.setAttribute('aria-pressed', String(isVisible));
      visibilityToggle.textContent = isVisible
        ? copy('Hide', 'लुकाउनुहोस्')
        : copy('Show', 'देखाउनुहोस्');
      visibilityToggle.setAttribute(
        'aria-label',
        isVisible ? copy('Hide password', 'पासवर्ड लुकाउनुहोस्') : copy('Show password', 'पासवर्ड देखाउनुहोस्')
      );
    });
  }

  const escapeDomainInput = (value) => {
    let candidate = value.trim();
    if (!candidate) return '';
    if (/^[a-z][a-z0-9+.-]*:/i.test(candidate) && !/^https?:\/\//i.test(candidate)) return '';
    if (!/^https?:\/\//i.test(candidate)) candidate = `https://${candidate}`;
    try {
      return new URL(candidate).hostname.replace(/^www\./i, '').toLowerCase();
    } catch {
      return '';
    }
  };

  const readApiJson = async (response) => {
    let data;
    try {
      data = await response.json();
    } catch {
      throw new Error(copy('The server returned an invalid JSON response.', 'सर्भरले अमान्य JSON प्रतिक्रिया दियो।'));
    }
    if (!response.ok) {
      throw new Error(typeof data?.error === 'string' ? data.error : `${copy('Request failed', 'अनुरोध असफल भयो')} (${response.status}).`);
    }
    return data;
  };

  const loadScamSample = async () => {
    const response = await fetch('api/samples.php', {
      headers: { 'Accept': 'application/json' },
      credentials: 'same-origin',
    });
    const samples = await readApiJson(response);
    const sample = Array.isArray(samples)
      ? samples.find((item) => item && typeof item.text === 'string' && item.text.trim() !== '')
      : null;
    if (!sample) {
      throw new Error(copy('No valid sample is available.', 'मान्य नमुना उपलब्ध छैन।'));
    }
    return sample.text;
  };

  const requestScamAnalysis = async (text, csrfToken) => {
    const response = await fetch('api/analyze.php', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
        'X-CSRF-Token': csrfToken,
      },
      body: JSON.stringify({
        text,
        lang: isNepali ? 'np' : 'en',
      }),
      credentials: 'same-origin',
    });
    const result = await readApiJson(response);
    const onlineStatuses = [
      'reachable', 'dns_error', 'dns_unresolved', 'no_public_address', 'tls_unverified',
      'https_unreachable', 'http_unreachable', 'unsupported_hostname', 'ip_address', 'unavailable',
      'check_limit', 'unsupported_scheme', 'unsupported_port', 'url_too_long', 'invalid_url',
    ];
    if (!result || !['HIGH', 'MEDIUM', 'LOW', 'NONE', 'UNVERIFIED'].includes(result.level)
      || !Number.isFinite(result.score) || !Array.isArray(result.flags) || !Array.isArray(result.domains)
      || !Array.isArray(result.risk_factors)
      || !result.guidance || !Array.isArray(result.guidance.potential_impacts)
      || !Array.isArray(result.guidance.safety_actions)
      || result.guidance.potential_impacts.some((item) => typeof item !== 'string')
      || result.guidance.safety_actions.some((item) => typeof item !== 'string')
      || result.domains.some((domain) => !domain || typeof domain.host !== 'string'
        || !domain.online_check || !onlineStatuses.includes(domain.online_check.status)
        || !(domain.online_check.http_status === null || Number.isInteger(domain.online_check.http_status))
        || (domain.online_check.security_posture !== undefined && domain.online_check.security_posture !== null
          && (!Array.isArray(domain.online_check.security_posture.missing)
            || typeof domain.online_check.security_posture.complete !== 'boolean'
            || !['cookies_observed', 'cookies_missing_secure', 'cookies_missing_httponly',
              'cookies_missing_samesite', 'samesite_none_without_secure'].every((key) =>
              domain.online_check.security_posture[key] === null
              || Number.isInteger(domain.online_check.security_posture[key])))))
      || result.risk_factors.some((factor) => !factor || typeof factor.label !== 'string'
        || !Number.isInteger(factor.points) || factor.points < 0 || typeof factor.detected !== 'boolean')) {
      throw new Error(copy('The analysis response was invalid.', 'विश्लेषणको प्रतिक्रिया अमान्य छ।'));
    }
    return result;
  };

  const renderRisk = (container, result) => {
    if (!container) return;
    container.replaceChildren();
    const badge = document.createElement('span');
    const level = ['HIGH', 'MEDIUM', 'LOW', 'NONE', 'UNVERIFIED'].includes(result.level) ? result.level : 'MEDIUM';
    const levelClass = {
      HIGH: 'dp-risk-high',
      MEDIUM: 'dp-risk-mid',
      LOW: 'dp-risk-low',
      NONE: 'dp-risk-none',
      UNVERIFIED: 'dp-risk-none',
    }[level];
    const levelLabel = {
      HIGH: copy('HIGH RISK', 'उच्च जोखिम'),
      MEDIUM: copy('MEDIUM RISK', 'मध्यम जोखिम'),
      LOW: copy('LOW RISK', 'कम जोखिम'),
      NONE: copy('NO RISK SIGNALS', 'जोखिम सङ्केत छैन'),
      UNVERIFIED: copy('UNVERIFIED — CANNOT CONFIRM IDENTITY', 'पुष्टि नभएको — पहिचान प्रमाणित गर्न सकिँदैन'),
    }[level];
    badge.className = `dp-risk ${levelClass}`;
    badge.textContent = `${levelLabel}${Number.isFinite(result.score) ? ` · ${copy('pattern points', 'ढाँचा अङ्क')} ${result.score}/100` : ''}`;
    container.append(badge);

    if (result.guidance
      && Array.isArray(result.guidance.potential_impacts)
      && Array.isArray(result.guidance.safety_actions)) {
      const guidancePanel = document.createElement('section');
      guidancePanel.className = `dp-threat-guidance dp-threat-guidance-${level.toLowerCase()}`;
      const alert = document.createElement('p');
      alert.className = 'dp-threat-guidance-alert';
      alert.textContent = {
        HIGH: copy('DANGER SIGNS — Treat as dangerous until independently verified. This is not proof of fraud.', 'खतराका सङ्केत — स्वतन्त्र रूपमा पुष्टि नभएसम्म खतरनाक मानेर अघि नबढ्नुहोस्। यो ठगीको प्रमाण होइन।'),
        MEDIUM: copy('WARNING SIGNS — Do not act or share details until verified.', 'चेतावनी सङ्केत — पुष्टि नगरी कुनै कदम नचाल्नुहोस् वा विवरण नदिनुहोस्।'),
        LOW: copy('CAUTION — Verify the source before acting.', 'सावधानी — कदम चाल्नुअघि स्रोत पुष्टि गर्नुहोस्।'),
        UNVERIFIED: copy('UNVERIFIED — Do not enter details or pay until checked through a trusted route.', 'पुष्टि नभएको — विश्वासिलो माध्यमबाट जाँच नगरेसम्म विवरण नदिनुहोस् वा भुक्तानी नगर्नुहोस्।'),
        NONE: copy('NO COMMON SIGNS FOUND — This check cannot guarantee safety.', 'सामान्य सङ्केत भेटिएनन् — यो जाँचले सुरक्षाको ग्यारेन्टी गर्दैन।'),
      }[level];
      guidancePanel.append(alert);

      const guidanceGrid = document.createElement('div');
      guidanceGrid.className = 'dp-threat-guidance-grid';
      [
        {
          title: copy('What could happen next', 'अब के हुन सक्छ'),
          items: result.guidance.potential_impacts,
        },
        {
          title: copy('What to do now', 'अहिले के गर्ने'),
          items: result.guidance.safety_actions,
        },
      ].forEach(({ title, items }) => {
        if (!items.length) return;
        const section = document.createElement('section');
        const heading = document.createElement('h3');
        heading.textContent = title;
        const list = document.createElement('ul');
        items.forEach((text) => {
          const item = document.createElement('li');
          item.textContent = text;
          list.append(item);
        });
        section.append(heading, list);
        guidanceGrid.append(section);
      });
      guidancePanel.append(guidanceGrid);
      container.append(guidancePanel);
    }

    const flags = Array.isArray(result.flags) ? result.flags : [];
    if (flags.length) {
      const heading = document.createElement('strong');
      heading.className = 'dp-analysis-reasons-title';
      heading.textContent = copy('Why this was flagged', 'यो किन शङ्कास्पद देखियो');
      const list = document.createElement('ul');
      list.className = 'dp-flag-list';
      flags.forEach((flag) => {
        const item = document.createElement('li');
        item.textContent = String(flag);
        list.append(item);
      });
      container.append(heading, list);
    } else if (!result.guidance) {
      const explanation = document.createElement('p');
      explanation.className = 'dp-analysis-explanation';
      explanation.textContent = level === 'UNVERIFIED'
        ? copy(
          'No pattern warnings were found, but the website could not be verified online. Do not assume it is safe.',
          'ढाँचा-आधारित चेतावनी भेटिएन, तर वेबसाइट अनलाइन प्रमाणीकरण भएन। यसलाई सुरक्षित नमान्नुहोस्।'
        )
        : copy(
          'No common warning signs were detected. This does not prove the message is safe.',
          'सामान्य चेतावनी सङ्केत भेटिएनन्। यसको अर्थ सन्देश सुरक्षित छ भन्ने प्रमाण होइन।'
        );
      container.append(explanation);
    }
    if (result.advice && !result.guidance) {
      const advice = document.createElement('p');
      advice.className = 'dp-advice';
      advice.textContent = result.advice;
      container.append(advice);
    }
  };

  const analyzerInput = document.getElementById('analyzerInput');
  const analyzeButton = document.getElementById('analyzeMessage');
  if (analyzerInput && analyzeButton) {
    const output = document.getElementById('analysisResult');
    const status = document.getElementById('analysisStatus');
    const domainsOutput = document.getElementById('domainComparisons');
    const characterCount = document.getElementById('analyzerCharacterCount');
    const clearInputButton = document.getElementById('clearAnalysisInput');
    const copySummaryButton = document.getElementById('copyAnalysisSummary');
    const actionStatus = document.getElementById('analysisActionStatus');
    const analyzerEncoder = new TextEncoder();
    let latestAnalysisResult = null;
    const getInputByteLength = () => analyzerEncoder.encode(analyzerInput.value.trim()).length;
    const updateCharacterCount = () => {
      const byteLength = getInputByteLength();
      if (characterCount) {
        characterCount.textContent = `${byteLength.toLocaleString()} / 12,000 ${copy('bytes', 'बाइट')}`;
        characterCount.classList.toggle('is-over-limit', byteLength > 12000);
      }
      return byteLength;
    };

    const showDomains = (domains) => {
      if (!domainsOutput) return;
      domainsOutput.replaceChildren();
      if (!domains.length) {
        const hint = document.createElement('p');
        hint.className = 'dp-muted dp-small';
        hint.textContent = copy('No web domains were found in this message.', 'यस सन्देशमा वेब डोमेन भेटिएन।');
        domainsOutput.append(hint);
        return;
      }
      domains.forEach((domain) => {
        const check = domain.online_check;
        const isHttpLink = domain.scheme === 'http';
        const isOtherScheme = !['https', 'http', 'unspecified'].includes(domain.scheme);
        const isReachable = check.status === 'reachable' && domain.scheme === 'https';
        const responseStatus = check.http_status;
        const isNotFound = check.status === 'reachable' && [404, 410].includes(responseStatus);
        const isRedirect = check.status === 'reachable' && responseStatus >= 300 && responseStatus < 400;
        const isErrorResponse = check.status === 'reachable' && responseStatus >= 400;
        const isWarning = domain.platform_lookalike || domain.url_userinfo || domain.temporary_tunnel_host || isHttpLink || isOtherScheme || isNotFound || isRedirect || isErrorResponse
          || ['dns_unresolved', 'no_public_address', 'tls_unverified', 'https_unreachable', 'http_unreachable'].includes(check.status);
        const row = document.createElement('div');
        row.className = `dp-domain-row ${isWarning ? 'dp-domain-warning' : isReachable ? 'dp-domain-online' : 'dp-domain-unknown'}`;
        const icon = document.createElement('span');
        icon.textContent = isWarning ? '!' : isReachable ? '✓' : '?';
        const details = document.createElement('div');
        const title = document.createElement('strong');
        const statusMessages = {
          reachable: copy('URL responded to a HEAD request; TLS certificate is valid for HTTPS.', 'URL ले HEAD अनुरोधको जवाफ दियो; HTTPS का लागि TLS प्रमाणपत्र मान्य छ।'),
          dns_error: copy('DNS lookup failed; the URL was not checked.', 'DNS खोजी असफल भयो; URL जाँचिएन।'),
          dns_unresolved: copy('HOST NOT FOUND — DNS returned no records during this check. This may be temporary.', 'होस्ट भेटिएन — यो जाँचमा DNS ले रेकर्ड दिएन। यो अस्थायी हुन सक्छ।'),
          no_public_address: copy('No public IP found; connection was blocked and security is unverified.', 'सार्वजनिक IP भेटिएन; जडान रोकियो र सुरक्षा प्रमाणीकरण भएन।'),
          tls_unverified: copy('WARNING: TLS handshake or certificate validation failed; do not trust this connection.', 'चेतावनी: TLS जडान वा प्रमाणपत्र प्रमाणीकरण असफल भयो; यो जडानमा विश्वास नगर्नुहोस्।'),
          https_unreachable: copy('HTTPS did not respond; the URL could not be confirmed.', 'HTTPS ले प्रतिक्रिया दिएन; URL पुष्टि गर्न सकिएन।'),
          http_unreachable: copy('HTTP did not respond; the URL could not be confirmed.', 'HTTP ले प्रतिक्रिया दिएन; URL पुष्टि गर्न सकिएन।'),
          unsupported_hostname: copy('Certificate was not checked for this hostname format; security is unverified.', 'यो होस्टनाम ढाँचाको प्रमाणपत्र जाँचिएन; सुरक्षा प्रमाणीकरण भएन।'),
          ip_address: copy('Raw IP address was not checked for a certificate; security is unverified.', 'कच्चा IP ठेगानाको प्रमाणपत्र जाँचिएन; सुरक्षा प्रमाणीकरण भएन।'),
          unavailable: copy('Online URL check is unavailable.', 'अनलाइन URL जाँच उपलब्ध छैन।'),
          check_limit: copy('Not checked: the four-URL limit was reached.', 'जाँचिएन: चार URL को सीमा पुग्यो।'),
          unsupported_scheme: copy('Not checked: only HTTP and HTTPS URLs are supported.', 'जाँचिएन: HTTP र HTTPS URL मात्र समर्थित छन्।'),
          unsupported_port: copy('Not checked: only the standard HTTP and HTTPS ports are supported.', 'जाँचिएन: मानक HTTP र HTTPS पोर्ट मात्र समर्थित छन्।'),
          url_too_long: copy('Not checked: this URL path and query exceed the check limit.', 'जाँचिएन: URL पथ र query जाँच सीमाभन्दा लामो छ।'),
          invalid_url: copy('Not checked: this URL path contains unsupported characters.', 'जाँचिएन: URL पथमा असमर्थित अक्षर छन्।'),
        };
        let responseSummary = statusMessages[check.status];
        if (check.status === 'reachable') {
          if (responseStatus === 404) {
            responseSummary = copy(
              'PAGE NOT FOUND — this URL returned HTTP 404. The hostname responded; this does not mean the whole website is offline.',
              'पृष्ठ भेटिएन — यो URL ले HTTP 404 दियो। होस्टनामले प्रतिक्रिया दियो; यसको अर्थ पूरै वेबसाइट बन्द छ भन्ने होइन।'
            );
          } else if (responseStatus === 410) {
            responseSummary = copy(
              'PAGE REMOVED — this URL returned HTTP 410. The hostname responded; this does not mean the whole website is offline.',
              'पृष्ठ हटाइएको — यो URL ले HTTP 410 दियो। होस्टनामले प्रतिक्रिया दियो; यसको अर्थ पूरै वेबसाइट बन्द छ भन्ने होइन।'
            );
          } else if (responseStatus >= 300 && responseStatus < 400) {
            responseSummary = copy(
              `This URL returned HTTP ${responseStatus} and redirects elsewhere; the destination was not checked.`,
              `यो URL ले HTTP ${responseStatus} दियो र अर्को ठेगानातर्फ रिडाइरेक्ट गर्छ; गन्तव्य जाँचिएन।`
            );
          } else if (responseStatus === 405 || responseStatus === 501) {
            responseSummary = copy(
              `The server returned HTTP ${responseStatus} to HEAD; this check cannot confirm whether the page exists.`,
              `HEAD मा सर्भरले HTTP ${responseStatus} दियो; यो जाँचले पृष्ठ छ कि छैन पुष्टि गर्न सक्दैन।`
            );
          } else if (responseStatus >= 400) {
            responseSummary = copy(
              `The URL returned HTTP ${responseStatus}; page existence could not be confirmed.`,
              `URL ले HTTP ${responseStatus} दियो; पृष्ठ छ कि छैन पुष्टि गर्न सकिएन।`
            );
          } else {
            responseSummary = copy(
              `URL responded with HTTP ${responseStatus} to a HEAD request.`,
              `URL ले HEAD अनुरोधमा HTTP ${responseStatus} जवाफ दियो।`
            );
          }
        }
        title.textContent = domain.platform_lookalike
          ? copy(
            `Possible ${domain.platform_name} impersonation: this hostname is outside its known official domains`,
            `सम्भावित ${domain.platform_name} प्रतिरूपण: यो होस्टनाम ज्ञात आधिकारिक डोमेनबाहिर छ`
          )
          : domain.url_userinfo
          ? copy(
            'Suspicious URL format: text before @ can disguise the actual hostname.',
            'शङ्कास्पद URL ढाँचा: @ अघिको पाठले वास्तविक होस्टनाम लुकाउन सक्छ।'
          )
          : domain.temporary_tunnel_host
          ? copy(
            'Unverified temporary tunnel hostname; its operator is not established by this check.',
            'अप्रमाणित अस्थायी टनेल होस्टनाम; यो जाँचले यसको सञ्चालक पुष्टि गर्दैन।'
          )
          : isHttpLink
          ? copy('NOT SECURE: this link uses unencrypted HTTP', 'सुरक्षित छैन: यो लिङ्कले इन्क्रिप्ट नगरिएको HTTP प्रयोग गर्छ')
          : isOtherScheme
          ? copy(`WARNING: this link uses ${domain.scheme}, not HTTPS`, `चेतावनी: यो लिङ्कले HTTPS होइन ${domain.scheme} प्रयोग गर्छ`)
          : domain.scheme === 'unspecified' && check.status === 'reachable'
          ? copy('HTTPS works, but the message did not specify HTTPS', 'HTTPS चलेको छ तर सन्देशमा HTTPS उल्लेख छैन')
          : statusMessages[check.status];
        const host = document.createElement('small');
        host.className = 'dp-domain-host';
        host.textContent = domain.host;
        const metadata = document.createElement('small');
        metadata.className = 'dp-domain-meta';
        if (domain.platform_name) {
          const platformStatus = document.createElement('small');
          platformStatus.className = `dp-domain-platform ${domain.official_platform_domain ? 'is-known' : 'is-lookalike'}`;
          platformStatus.textContent = domain.official_platform_domain && domain.scheme === 'https' && check.status === 'reachable'
            ? copy(
              `Known official ${domain.platform_name} domain; TLS certificate is valid. This verifies the connection, not the content.`,
              `ज्ञात आधिकारिक ${domain.platform_name} डोमेन; TLS प्रमाणपत्र मान्य छ। यसले जडान प्रमाणित गर्छ, सामग्री होइन।`
            )
            : domain.official_platform_domain
            ? copy(
              `Known ${domain.platform_name} platform domain; this does not verify its page, profile, message, or redirect.`,
              `ज्ञात ${domain.platform_name} प्लेटफर्म डोमेन; यसले पृष्ठ, प्रोफाइल, सन्देश वा रिडाइरेक्ट प्रमाणित गर्दैन।`
            )
            : copy(
              `${domain.platform_name} appears in a hostname outside its known official domains.`,
              `${domain.platform_name} नाम ज्ञात आधिकारिक डोमेनबाहिरको होस्टनाममा देखिन्छ।`
            );
          details.append(platformStatus);
        }
        if (domain.url_userinfo) {
          const userInfoWarning = document.createElement('small');
          userInfoWarning.className = 'dp-domain-signal-warning';
          userInfoWarning.textContent = copy(
            'Text before @ is not the host. The actual hostname is shown above.',
            '@ अघिको पाठ होस्ट होइन। वास्तविक होस्टनाम माथि देखाइएको छ।'
          );
          details.append(userInfoWarning);
        }
        if (domain.temporary_tunnel_host) {
          const tunnelWarning = document.createElement('small');
          tunnelWarning.className = 'dp-domain-signal-warning';
          tunnelWarning.textContent = copy(
            'Temporary tunnel domain: the page owner and content are unverified.',
            'अस्थायी टनेल डोमेन: पृष्ठको सञ्चालक र सामग्री पुष्टि भएका छैनन्।'
          );
          details.append(tunnelWarning);
        }
        const country = domain.tld_country ? ` (${domain.tld_country})` : '';
        const scheme = domain.scheme === 'https'
          ? 'HTTPS'
          : domain.scheme === 'http'
          ? copy('HTTP (not encrypted)', 'HTTP (इन्क्रिप्टेड छैन)')
          : domain.scheme === 'unspecified'
          ? copy('scheme not shown', 'ठेगाना योजना देखाइएको छैन')
          : domain.scheme;
        const ending = domain.suffix || domain.tld || copy('not applicable', 'लागू हुँदैन');
        metadata.textContent = [`${copy('Ending', 'डोमेन अन्त्य')}: ${ending}`, `${domain.tld_type}${country}`, scheme]
          .filter(Boolean)
          .join(' · ');
        details.append(title, host);
        const responseNote = document.createElement('small');
        responseNote.className = isNotFound ? 'dp-domain-signal-warning' : 'dp-domain-meta';
        responseNote.textContent = responseSummary;
        details.append(responseNote);
        if (isHttpLink) {
          const httpWarning = document.createElement('small');
          httpWarning.className = 'dp-domain-signal-warning';
          httpWarning.textContent = copy(
            'The submitted path and query were checked over unencrypted HTTP.',
            'दिइएको पथ र query इन्क्रिप्ट नगरिएको HTTP बाट जाँचियो।'
          );
          details.append(httpWarning);
        }
        details.append(metadata);
        const posture = check.security_posture;
        if (posture) {
          const postureBox = document.createElement('div');
          postureBox.className = 'dp-domain-posture';
          const postureTitle = document.createElement('strong');
          postureTitle.textContent = copy('Observed security headers & cookies', 'देखिएका सुरक्षा हेडर र कुकी');
          postureBox.append(postureTitle);
          if (!posture.complete) {
            const incomplete = document.createElement('small');
            incomplete.textContent = copy(
              'Header response was incomplete; no missing-header or cookie conclusion is shown.',
              'हेडर प्रतिक्रिया अपूर्ण थियो; हराएका हेडर वा कुकीबारे निष्कर्ष देखाइएको छैन।'
            );
            postureBox.append(incomplete);
          } else {
            const headerNames = {
              hsts: copy('HSTS', 'HSTS'),
              csp: copy('Content Security Policy', 'Content Security Policy'),
              nosniff: copy('X-Content-Type-Options: nosniff', 'X-Content-Type-Options: nosniff'),
              referrer_policy: copy('Referrer-Policy', 'Referrer-Policy'),
              frame_protection: copy('Frame protection (CSP/X-Frame-Options)', 'फ्रेम सुरक्षा (CSP/X-Frame-Options)'),
            };
            const missingHeaders = posture.missing.map((key) => headerNames[key]).filter(Boolean);
            const headerText = document.createElement('small');
            headerText.textContent = missingHeaders.length
              ? `${copy('Not observed on this response', 'यो प्रतिक्रियामा नदेखिएका')}: ${missingHeaders.join(', ')}. ${copy('This is a configuration signal, not proof of a vulnerability.', 'यो कन्फिगरेसन सङ्केत हो, कमजोरीको प्रमाण होइन।')}`
              : copy(
                'Checked headers were present on this response; this does not prove the site is secure.',
                'जाँचिएका हेडर यस प्रतिक्रियामा थिए; यसले साइट सुरक्षित भएको प्रमाणित गर्दैन।'
              );
            postureBox.append(headerText);

            const cookieText = document.createElement('small');
            if (posture.cookies_observed === 0) {
              cookieText.textContent = copy(
                'No Set-Cookie header was observed on HEAD /. Other pages or login flows may set cookies.',
                'HEAD / प्रतिक्रियामा Set-Cookie हेडर देखिएन। अन्य पृष्ठ वा लगइन प्रक्रियाले कुकी सेट गर्न सक्छ।'
              );
            } else {
              const cookieIssues = [];
              if (posture.cookies_missing_secure > 0) {
                cookieIssues.push(`${posture.cookies_missing_secure} ${copy('missing Secure', 'मा Secure छैन')}`);
              }
              if (posture.cookies_missing_httponly > 0) {
                cookieIssues.push(`${posture.cookies_missing_httponly} ${copy('missing HttpOnly', 'मा HttpOnly छैन')}`);
              }
              if (posture.cookies_missing_samesite > 0) {
                cookieIssues.push(`${posture.cookies_missing_samesite} ${copy('missing SameSite', 'मा SameSite छैन')}`);
              }
              const cookieLimitations = [];
              if (posture.cookies_missing_secure > 0) {
                cookieLimitations.push(copy(
                  'Missing Secure may allow a cookie to be sent over HTTP on a matching host.',
                  'Secure नभए मिल्दो होस्टमा HTTP बाट कुकी पठिन सक्छ।'
                ));
              }
              if (posture.cookies_missing_httponly > 0) {
                cookieLimitations.push(copy(
                  'Missing HttpOnly can expose a cookie to JavaScript if an XSS flaw exists.',
                  'HttpOnly नभए XSS कमजोरी हुँदा JavaScript ले कुकी पढ्न सक्छ।'
                ));
              }
              if (posture.cookies_missing_samesite > 0) {
                cookieLimitations.push(copy(
                  'Missing SameSite may weaken cross-site request protections; it does not prove cookie theft.',
                  'SameSite नभए क्रस-साइट अनुरोध सुरक्षा कमजोर हुन सक्छ; यसले कुकी चोरी प्रमाणित गर्दैन।'
                ));
              }
              cookieText.textContent = cookieIssues.length
                ? `${posture.cookies_observed} ${copy('cookie(s) observed', 'कुकी देखिए')}: ${cookieIssues.join('; ')}. ${cookieLimitations.join(' ')} ${copy('This check cannot determine whether cookies can be stolen.', 'यो जाँचले कुकी चोरी हुन सक्छ कि सक्दैन भनी निर्धारण गर्दैन।')}`
                : `${posture.cookies_observed} ${copy('cookie(s) observed with Secure, HttpOnly, and SameSite attributes.', 'कुकीमा Secure, HttpOnly र SameSite विशेषता देखिए।')} ${copy('This is not a guarantee against theft.', 'यसले चोरी नहुने ग्यारेन्टी गर्दैन।')}`;
            }
            postureBox.append(cookieText);
          }
          details.append(postureBox);
        }
        row.append(icon, details);
        domainsOutput.append(row);
      });
    };
    const clearAnalysisResults = () => {
      output?.replaceChildren();
      domainsOutput?.replaceChildren();
      latestAnalysisResult = null;
      if (copySummaryButton) copySummaryButton.hidden = true;
      if (actionStatus) actionStatus.textContent = '';
    };
    const markAnalysisStale = () => {
      if (!output?.children.length && !domainsOutput?.children.length && !status.textContent) return;
      clearAnalysisResults();
      status.textContent = copy(
        'Input changed. Analyze again to refresh the results.',
        'इनपुट परिवर्तन भयो। नतिजा अद्यावधिक गर्न फेरि विश्लेषण गर्नुहोस्।'
      );
    };

    const runAnalysis = async () => {
      if (analyzeButton.disabled) return;
      clearAnalysisResults();
      const text = analyzerInput.value.trim();
      if (!text) {
        status.textContent = copy('Paste a message or URL before analyzing.', 'विश्लेषण गर्नुअघि सन्देश वा URL राख्नुहोस्।');
        analyzerInput.focus();
        return;
      }
      if (getInputByteLength() > 12000) {
        status.textContent = copy(
          'This text is over the 12,000-byte limit. Shorten it and analyze again.',
          'यो पाठ १२,००० बाइटको सीमाभन्दा लामो छ। छोट्याएर फेरि विश्लेषण गर्नुहोस्।'
        );
        analyzerInput.focus();
        return;
      }
      analyzeButton.disabled = true;
      if (sampleButton) sampleButton.disabled = true;
      if (clearInputButton) clearInputButton.disabled = true;
      status.textContent = copy('Checking warning signs and live domain status…', 'चेतावनी संकेत र प्रत्यक्ष डोमेन स्थिति जाँच हुँदैछ…');
      try {
        const data = await requestScamAnalysis(text, analyzeButton.dataset.csrfToken);
        latestAnalysisResult = data;
        renderRisk(output, data);
        showDomains(data.domains);
        if (copySummaryButton) copySummaryButton.hidden = false;
        status.textContent = copy('Analysis complete. Online status is not proof that a site is trustworthy.', 'विश्लेषण पूरा भयो। अनलाइन स्थिति साइट विश्वासयोग्य भएको प्रमाण होइन।');
      } catch (error) {
        status.textContent = `${copy('Analysis could not be completed: ', 'विश्लेषण पूरा हुन सकेन: ')}${error.message}`;
      } finally {
        analyzeButton.disabled = false;
        if (sampleButton) sampleButton.disabled = false;
        if (clearInputButton) clearInputButton.disabled = false;
      }
    };

    updateCharacterCount();
    analyzerInput.addEventListener('input', () => {
      updateCharacterCount();
      markAnalysisStale();
    });
    analyzerInput.addEventListener('keydown', (event) => {
      if ((event.ctrlKey || event.metaKey) && event.key === 'Enter') {
        event.preventDefault();
        runAnalysis();
      }
    });
    const sampleButton = document.getElementById('loadScamSample');
    sampleButton?.addEventListener('click', async () => {
      clearAnalysisResults();
      sampleButton.disabled = true;
      if (clearInputButton) clearInputButton.disabled = true;
      status.textContent = copy('Loading sample…', 'नमुना लोड हुँदैछ…');
      try {
        analyzerInput.value = await loadScamSample();
        updateCharacterCount();
        await runAnalysis();
      } catch (error) {
        status.textContent = `${copy('Sample could not be loaded: ', 'नमुना लोड गर्न सकिएन: ')}${error.message}`;
      } finally {
        sampleButton.disabled = false;
        analyzeButton.disabled = false;
        if (clearInputButton) clearInputButton.disabled = false;
      }
    });

    clearInputButton?.addEventListener('click', () => {
      analyzerInput.value = '';
      updateCharacterCount();
      clearAnalysisResults();
      status.textContent = copy('Input and results cleared.', 'इनपुट र नतिजा हटाइयो।');
      analyzerInput.focus();
    });

    analyzeButton.addEventListener('click', runAnalysis);

    copySummaryButton?.addEventListener('click', async () => {
      if (!latestAnalysisResult) return;
      const result = latestAnalysisResult;
      const lines = [
        copy('Digital Prahari CyberShield summary', 'Digital Prahari CyberShield सारांश'),
        `${copy('Risk level', 'जोखिम स्तर')}: ${result.level} (${result.score}/100)`,
        `${copy('Signals', 'सङ्केत')}: ${result.flags.length ? `\n- ${result.flags.join('\n- ')}` : copy('No common signals detected.', 'सामान्य सङ्केत भेटिएनन्।')}`,
      ];
      if (result.domains.length) {
        lines.push(
          `${copy('Checked hosts', 'जाँचिएका होस्ट')}:`,
          ...result.domains.map(({ host, online_check: check }) =>
            `- ${host}: ${check.status}${check.http_status === null ? '' : ` (HTTP ${check.http_status})`}`
          )
        );
      }
      lines.push(copy('This pattern-based check is not a safety guarantee.', 'यो ढाँचा-आधारित जाँच सुरक्षाको ग्यारेन्टी होइन।'));
      try {
        await navigator.clipboard.writeText(lines.join('\n'));
        actionStatus.textContent = copy(
          'Safe summary copied. Your message and URL paths/queries were excluded.',
          'सुरक्षित सारांश प्रतिलिपि भयो। तपाईंको सन्देश र URL पथ/query समावेश गरिएन।'
        );
      } catch (error) {
        actionStatus.textContent = `${copy('Could not copy the summary: ', 'सारांश प्रतिलिपि हुन सकेन: ')}${error.message}`;
      }
    });

    const slipFile = document.getElementById('slipFile');
    const slipResult = document.getElementById('slipFileResult');
    let slipSelection = 0;
    slipFile?.addEventListener('change', async () => {
      const currentSelection = ++slipSelection;
      const file = slipFile.files?.[0];
      if (!slipResult) return;
      if (!file) {
        slipResult.textContent = '';
        return;
      }
      if (!file.type.startsWith('image/')) {
        slipResult.textContent = copy('Choose an image file.', 'तस्बिर फाइल छान्नुहोस्।');
        return;
      }
      if (file.size > 25 * 1024 * 1024) {
        slipResult.textContent = copy('The image must be 25 MB or smaller.', 'तस्बिर २५ MB वा सोभन्दा सानो हुनुपर्छ।');
        return;
      }
      slipResult.textContent = copy('Calculating a local fingerprint…', 'स्थानीय फिङ्गरप्रिन्ट गणना हुँदैछ…');
      try {
        const hash = await window.sha256File(file);
        if (currentSelection !== slipSelection) return;
        slipResult.textContent = `${file.name} · ${formatBytes(file.size)} · SHA-256: ${hash}`;
      } catch (error) {
        if (currentSelection !== slipSelection) return;
        slipResult.textContent = `${copy('Could not hash this file: ', 'यो फाइल ह्यास गर्न सकिएन: ')}${error.message}`;
      }
    });
  }

  const impersonationButton = document.getElementById('checkImpersonation');
  if (impersonationButton) {
    impersonationButton.addEventListener('click', () => {
      const name = document.getElementById('claimedName')?.value.trim() || '';
      const knownUrl = document.getElementById('officialProfile')?.value.trim() || '';
      const suspiciousText = document.getElementById('suspiciousProfile')?.value.trim() || '';
      const result = document.getElementById('impersonationResult');
      if (!suspiciousText) {
        renderRisk(result, { level: 'UNVERIFIED', flags: [copy('Enter a public profile URL or message to review. No identity check has been performed.', 'सार्वजनिक प्रोफाइल URL वा सन्देश समीक्षा गर्न लेख्नुहोस्। पहिचान जाँच गरिएको छैन।')] });
        return;
      }
      const officialHost = escapeDomainInput(knownUrl);
      const candidates = suspiciousText.match(/(?:https?:\/\/|www\.)[^\s<>"']+|(?<![\w@])(?:[a-z0-9-]+\.)+[a-z]{2,63}(?:\/[^\s<>"']*)?/gi) || [];
      const flags = [];
      const signals = new Set();
      const suspiciousHosts = [];
      candidates.forEach((candidate) => {
        const host = escapeDomainInput(candidate.replace(/[),.;!?]+$/, ''));
        if (!host) return;
        suspiciousHosts.push(host);
        if (officialHost && host !== officialHost && !host.endsWith(`.${officialHost}`)) {
          signals.add('domain-mismatch');
          flags.push(`${copy('Link differs from the reference you entered (not independently verified): ', 'लिङ्क तपाईंले दिएको सन्दर्भभन्दा फरक छ (स्वतन्त्र रूपमा पुष्टि गरिएको छैन): ')}${host}`);
        }
        try {
          const parsed = new URL(candidate.match(/^https?:\/\//i) ? candidate : `https://${candidate}`);
          const punycode = parsed.hostname.split('.').some((label) => label.startsWith('xn--'));
          const ipAddress = parsed.hostname.startsWith('[') || /^\d{1,3}(?:\.\d{1,3}){3}$/.test(parsed.hostname);
          if (parsed.protocol !== 'https:' || ipAddress || punycode) {
            signals.add('unusual-url');
            flags.push(copy('The link uses HTTP, an IP address, or an encoded domain; inspect it carefully.', 'लिङ्कमा HTTP, IP ठेगाना वा सङ्केतित डोमेन छ; सावधानीपूर्वक जाँच्नुहोस्।'));
          }
        } catch {
          signals.add('invalid-url');
          flags.push(copy('A link could not be parsed as a valid web address.', 'एउटा लिङ्क मान्य वेब ठेगानाका रूपमा पढ्न सकिएन।'));
        }
      });
      if (/\b(?:otp|mpin|password|verify account|send money|urgent|blocked|prize|winner)\b|ओटिपी|पासवर्ड|तुरुन्त/i.test(suspiciousText)) {
        signals.add('credential-or-pressure');
        flags.push(copy('The message includes a credential request, urgency, or reward cue.', 'सन्देशमा प्रमाणपत्र अनुरोध, हतार वा पुरस्कारको सङ्केत छ।'));
      }
      if (!officialHost && candidates.length) {
        flags.push(copy('No official reference was supplied; the link cannot be compared to the service.', 'आधिकारिक सन्दर्भ नदिइएकाले लिङ्क सेवासँग तुलना गर्न सकिँदैन।'));
      }
      if (officialHost && suspiciousHosts.some((host) => host === officialHost || host.endsWith(`.${officialHost}`))) {
        flags.push(copy('A link matches the reference you entered only; this does not verify account ownership or safety.', 'लिङ्क तपाईंले दिएको सन्दर्भसँग मात्र मेल खान्छ; यसले खाता स्वामित्व वा सुरक्षा प्रमाणित गर्दैन।'));
      }
      if (!signals.size) flags.push(copy('No local warning pattern was detected, but this tool cannot authenticate the account or profile.', 'स्थानीय चेतावनी ढाँचा भेटिएन, तर यो उपकरणले खाता वा प्रोफाइलको प्रमाणिकता पुष्टि गर्न सक्दैन।'));
      if (name) flags.unshift(`${copy('Claim being checked: ', 'जाँच भइरहेको दाबी: ')}${name}`);
      if (suspiciousHosts.length === 0) flags.push(copy('No URL was detected. Verify the profile using the platform’s official app.', 'URL भेटिएन। प्लेटफर्मको आधिकारिक एपबाट प्रोफाइल पुष्टि गर्नुहोस्।'));
      renderRisk(result, { level: signals.size >= 2 ? 'HIGH' : signals.size === 1 ? 'MEDIUM' : 'UNVERIFIED', flags });
    });
  }

  const firstAidButton = document.getElementById('createFirstAidPlan');
  if (firstAidButton) {
    const firstAidResults = document.getElementById('firstAidResults');
    const firstAidPlan = document.getElementById('firstAidPlan');
    const firstAidStatus = document.getElementById('firstAidStatus');
    const firstAidProgress = document.getElementById('firstAidProgress');
    const firstAidPrint = document.getElementById('printFirstAidPlan');
    const actionPlans = {
      money: {
        title: copy('Money transferred or an unknown transaction', 'पैसा पठाइएको वा अपरिचित कारोबार'),
        steps: [
          copy('Contact your bank or wallet provider immediately using its official app, the number on your card, or a number you independently know. Ask whether they can block further transfers, freeze the affected instrument, or try to recall the transaction.', 'आफ्नो बैंक वा वालेट प्रदायकलाई आधिकारिक एप, कार्डमा भएको नम्बर वा आफूले स्वतन्त्र रूपमा चिनेको नम्बरबाट तुरुन्त सम्पर्क गर्नुहोस्। थप कारोबार रोक्न, प्रभावित माध्यम रोक्का गर्न वा कारोबार फिर्ता प्रयास गर्न सकिन्छ कि सोध्नुहोस्।'),
          copy('Secure the affected account from a trusted device: change its password, sign out other sessions, and follow the provider’s advice about cards, PINs, and wallet access.', 'विश्वासिलो उपकरणबाट प्रभावित खाता सुरक्षित गर्नुहोस्: पासवर्ड बदल्नुहोस्, अन्य सेसन बन्द गर्नुहोस् र कार्ड, PIN तथा वालेट पहुँचबारे प्रदायकको सल्लाह पालना गर्नुहोस्।'),
          copy('Keep the transaction reference, amount, date/time, recipient details, and original messages. Share them only with your provider or official reporting channel.', 'कारोबार सन्दर्भ, रकम, मिति/समय, प्राप्तकर्ताको विवरण र मूल सन्देश सुरक्षित राख्नुहोस्। प्रदायक वा आधिकारिक रिपोर्ट माध्यमसँग मात्र साझा गर्नुहोस्।'),
        ],
      },
      credentials: {
        title: copy('Password, OTP, MPIN, or identity document shared', 'पासवर्ड, OTP, MPIN वा परिचयपत्र साझा गरिएको'),
        steps: [
          copy('If a password, OTP, or MPIN was shared, contact the affected bank, wallet, or service through its official channel now. Ask them to secure access and review recent activity; never give another OTP to a caller.', 'पासवर्ड, OTP वा MPIN साझा गरिएको भए सम्बन्धित बैंक, वालेट वा सेवालाई आधिकारिक माध्यमबाट अहिले नै सम्पर्क गर्नुहोस्। पहुँच सुरक्षित गर्न र हालका गतिविधि जाँच्न अनुरोध गर्नुहोस्; फोन गर्ने व्यक्तिलाई अर्को OTP नदिनुहोस्।'),
          copy('From a trusted device, change the exposed password and any reused passwords. Sign out other sessions and enable the service’s multi-factor protection if available.', 'विश्वासिलो उपकरणबाट खुलासा भएको पासवर्ड र अन्यत्र दोहोर्‍याइएको पासवर्ड बदल्नुहोस्। अन्य सेसन बन्द गरी उपलब्ध भए बहु-चरण सुरक्षा चालु गर्नुहोस्।'),
          copy('If identity documents were sent, contact the relevant service through its official channel, explain what was shared, and ask what protective steps they recommend.', 'परिचयपत्र पठाइएको भए सम्बन्धित सेवालाई आधिकारिक माध्यमबाट सम्पर्क गरी के साझा भयो बताउनुहोस् र उनीहरूले सुझाएका सुरक्षा कदम सोध्नुहोस्।'),
        ],
      },
      remote: {
        title: copy('Remote-access software installed or screen shared', 'रिमोट पहुँच सफ्टवेयर स्थापना वा स्क्रिन साझा गरिएको'),
        steps: [
          copy('Disconnect the affected device from Wi-Fi or mobile data. Do not use it to enter passwords, approve payments, or contact the person who instructed you.', 'प्रभावित उपकरणलाई Wi-Fi वा मोबाइल डाटाबाट विच्छेद गर्नुहोस्। पासवर्ड लेख्न, भुक्तानी स्वीकृत गर्न वा निर्देशन दिने व्यक्तिलाई सम्पर्क गर्न त्यसको प्रयोग नगर्नुहोस्।'),
          copy('Using a different trusted device, contact your bank or wallet provider through its official channel and secure accounts that were open or visible during the session.', 'अर्को विश्वासिलो उपकरणबाट आधिकारिक माध्यम हुँदै बैंक वा वालेट प्रदायकलाई सम्पर्क गर्नुहोस् र त्यो सत्रमा खुला वा देखिएका खाताहरू सुरक्षित गर्नुहोस्।'),
          copy('After securing accounts, remove the remote-access app or get help from a trusted technician. Review device permissions and recent account sessions.', 'खाता सुरक्षित गरेपछि रिमोट पहुँच एप हटाउनुहोस् वा विश्वासिलो प्राविधिकको सहायता लिनुहोस्। उपकरणका अनुमति र हालका खाता सेसन जाँच्नुहोस्।'),
        ],
      },
      account: {
        title: copy('Account access lost or taken over', 'खाताको पहुँच हराएको वा कब्जा भएको'),
        steps: [
          copy('Use the service’s official app or type its known website address yourself to start account recovery. Do not use recovery links sent by an unknown person.', 'खाता पुनःप्राप्ति सुरु गर्न सेवाको आधिकारिक एप खोल्नुहोस् वा आफूले चिनेको वेबसाइट ठेगाना आफैँ टाइप गर्नुहोस्। अपरिचित व्यक्तिले पठाएको पुनःप्राप्ति लिङ्क नचलाउनुहोस्।'),
          copy('Secure the email account and phone number used for recovery. Change reused passwords from a trusted device and sign out other sessions where the service allows it.', 'पुनःप्राप्तिका लागि प्रयोग भएको इमेल खाता र फोन नम्बर सुरक्षित गर्नुहोस्। विश्वासिलो उपकरणबाट दोहोर्‍याइएका पासवर्ड बदल्नुहोस् र सेवाले अनुमति दिएमा अन्य सेसन बन्द गर्नुहोस्।'),
          copy('Warn contacts through a separate trusted channel if the account may send messages or payment requests in your name.', 'खाताले तपाईंको नाममा सन्देश वा भुक्तानी अनुरोध पठाउन सक्छ भने अलग विश्वासिलो माध्यमबाट आफ्ना सम्पर्कलाई खबर गर्नुहोस्।'),
        ],
      },
      threat: {
        title: copy('Threats, blackmail, or online harassment', 'धम्की, ब्ल्याकमेल वा अनलाइन दुर्व्यवहार'),
        steps: [
          copy('If there is immediate physical danger, move somewhere safer and contact local emergency services or Nepal Police directly.', 'तत्काल शारीरिक खतरा भए सुरक्षित ठाउँमा जानुहोस् र स्थानीय आपतकालीन सेवा वा नेपाल प्रहरीलाई सिधै सम्पर्क गर्नुहोस्।'),
          copy('Preserve the original messages, account/profile links, dates, and relevant screenshots. Avoid editing originals; store a copy somewhere the other person cannot access.', 'मूल सन्देश, खाता/प्रोफाइल लिङ्क, मिति र सम्बन्धित स्क्रिनसट सुरक्षित राख्नुहोस्। मूल फाइल सम्पादन नगर्नुहोस्; अर्को व्यक्तिले पहुँच नपाउने ठाउँमा प्रतिलिपि राख्नुहोस्।'),
          copy('Avoid paying, retaliating, or meeting the person. Report the account or content through the platform and seek help from a trusted person and the appropriate authorities.', 'पैसा तिर्ने, बदला लिने वा व्यक्तिलाई भेट्ने काम नगर्नुहोस्। प्लेटफर्ममा खाता वा सामग्री रिपोर्ट गरी विश्वासिलो व्यक्ति र सम्बन्धित निकायबाट सहायता लिनुहोस्।'),
        ],
      },
      message: {
        title: copy('Suspicious message or link', 'शङ्कास्पद सन्देश वा लिङ्क'),
        steps: [
          copy('Stop interacting: do not reply, pay, share a code, or install an app because of the message. If a link is open, close it; do not enter more information.', 'सम्पर्क रोक्नुहोस्: सन्देशका कारण जवाफ, भुक्तानी, कोड साझा वा एप स्थापना नगर्नुहोस्। लिङ्क खुलेको छ भने बन्द गर्नुहोस् र थप जानकारी नलेख्नुहोस्।'),
          copy('Keep the original message, sender details, time, and URL for reference. Do not forward it with private information to public groups.', 'मूल सन्देश, पठाउने व्यक्तिको विवरण, समय र URL सुरक्षित राख्नुहोस्। निजी जानकारीसहित सार्वजनिक समूहमा नपठाउनुहोस्।'),
          copy('Verify the claim using the organization’s official app or contact details you find independently, not information in the message. You can use the analyzer for additional warning signs.', 'सन्देशमा भएको जानकारी होइन, संस्थाको आधिकारिक एप वा आफैँले स्वतन्त्र रूपमा फेला पारेको सम्पर्क विवरणबाट दाबी पुष्टि गर्नुहोस्। थप चेतावनी सङ्केतका लागि विश्लेषक प्रयोग गर्न सक्नुहुन्छ।'),
        ],
      },
    };
    const planOrder = ['money', 'credentials', 'remote', 'account', 'threat', 'message'];

    const updateFirstAidProgress = () => {
      const steps = Array.from(firstAidPlan.querySelectorAll('input[type="checkbox"]'));
      const completed = steps.filter((step) => step.checked).length;
      firstAidProgress.textContent = copy(
        `${completed} of ${steps.length} steps completed. Your progress is only held in this page.`,
        `${steps.length} मध्ये ${completed} कदम पूरा भयो। तपाईंको प्रगति यो पृष्ठमै मात्र रहन्छ।`
      );
    };

    firstAidButton.addEventListener('click', () => {
      const selected = new Set(
        Array.from(document.querySelectorAll('input[name="incident"]:checked'), (input) => input.value)
      );
      if (!selected.size) {
        firstAidStatus.textContent = copy('Select at least one situation to build a checklist.', 'कार्यसूची बनाउन कम्तीमा एउटा अवस्था छान्नुहोस्।');
        document.querySelector('input[name="incident"]')?.focus();
        return;
      }

      firstAidStatus.textContent = '';
      firstAidPlan.replaceChildren();
      planOrder.filter((key) => selected.has(key)).forEach((key, groupIndex) => {
        const plan = actionPlans[key];
        const section = document.createElement('section');
        section.className = 'dp-first-aid-group';
        const heading = document.createElement('h3');
        heading.textContent = plan.title;
        const list = document.createElement('ol');
        plan.steps.forEach((text, stepIndex) => {
          const item = document.createElement('li');
          const label = document.createElement('label');
          label.className = 'dp-first-aid-step';
          const checkbox = document.createElement('input');
          checkbox.type = 'checkbox';
          checkbox.setAttribute('aria-label', copy(
            `Mark step ${stepIndex + 1} in ${plan.title} complete`,
            `${plan.title} को ${stepIndex + 1} औँ कदम पूरा भएको चिन्ह लगाउनुहोस्`
          ));
          const description = document.createElement('span');
          description.textContent = text;
          label.append(checkbox, description);
          item.append(label);
          list.append(item);
        });
        section.append(heading, list);
        firstAidPlan.append(section);
      });
      firstAidResults.hidden = false;
      updateFirstAidProgress();
      firstAidResults.scrollIntoView({ behavior: 'smooth', block: 'start' });
    });

    firstAidPlan.addEventListener('change', updateFirstAidProgress);
    firstAidPrint.addEventListener('click', () => {
      document.body.classList.add('dp-first-aid-print-page');
      window.print();
    });
    window.addEventListener('afterprint', () => {
      document.body.classList.remove('dp-first-aid-print-page');
    });
  }

  const reportForm = document.getElementById('reportForm');
  if (reportForm) {
    document.body.classList.add('dp-report-print-page');
    const fileInput = document.getElementById('evidenceFiles');
    const signatureInput = document.getElementById('signatureEvidence');
    const signatureStatus = document.getElementById('signatureStatus');
    const hashList = document.getElementById('evidenceHashes');
    const reportPaper = document.getElementById('reportPaper');
    const output = document.getElementById('reportOutput');
    const copyButton = document.getElementById('copyReport');
    const downloadButton = document.getElementById('downloadReport');
    const printButton = document.getElementById('printReport');
    const shareButton = document.getElementById('shareEvidenceEmail');
    const emailButton = document.getElementById('emailReport');
    const draftStatus = document.getElementById('reportDraftStatus');
    const reportLetterDate = document.getElementById('reportLetterDate');
    const reviewPanel = document.getElementById('reportReview');
    const verificationStatus = document.getElementById('reportVerificationStatus');
    const verificationChecks = document.getElementById('reportVerificationChecks');
    const accuracyConfirm = document.getElementById('reportAccuracyConfirm');
    const emailConsent = document.getElementById('reportEmailConsent');
    const contactInput = document.getElementById('applicantContact');
    const incidentDateInput = document.getElementById('incidentDate');
    const incidentDateUnknown = document.getElementById('incidentDateUnknown');
    const hashStatus = document.createElement('p');
    hashStatus.className = 'dp-muted dp-small';
    hashStatus.setAttribute('aria-live', 'polite');
    hashList?.after(hashStatus);
    let fingerprints = [];
    let selectionId = 0;
    let hashingEvidence = false;
    let signatureObjectUrl = '';
    let letterText = '';
    let draftGeneration = 0;
    let reportActionsReady = false;
    const signatureSizeLimit = 10 * 1024 * 1024;
    const evidenceFileSizeLimit = 10 * 1024 * 1024;
    const evidenceTotalSizeLimit = 25 * 1024 * 1024;
    const evidenceFileCountLimit = 10;
    const isSupportedSignature = (file) => file.type !== 'image/svg+xml'
      && (file.type.startsWith('image/') || /\.(?:avif|bmp|gif|heic|heif|jpe?g|png|tiff?|webp)$/i.test(file.name));
    const validateApplicantContact = () => {
      const contact = contactInput.value.trim();
      const emailIsValid = /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(contact);
      const phoneDigits = contact.replace(/\D/g, '');
      const phoneIsValid = /^\+?[\d\s().-]+$/.test(contact) && phoneDigits.length >= 7 && phoneDigits.length <= 15;
      contactInput.setCustomValidity(emailIsValid || phoneIsValid
        ? ''
        : copy('Enter a valid email address or phone number.', 'मान्य इमेल ठेगाना वा फोन नम्बर राख्नुहोस्।'));
    };
    const updateIncidentDateRequirement = () => {
      incidentDateInput.required = !incidentDateUnknown.checked;
      incidentDateInput.disabled = incidentDateUnknown.checked;
      if (incidentDateUnknown.checked) incidentDateInput.setCustomValidity('');
    };
    contactInput.addEventListener('input', validateApplicantContact);
    contactInput.addEventListener('change', validateApplicantContact);
    incidentDateInput.addEventListener('input', () => incidentDateInput.setCustomValidity(''));
    incidentDateInput.addEventListener('change', () => incidentDateInput.setCustomValidity(''));
    incidentDateUnknown.addEventListener('change', updateIncidentDateRequirement);
    updateIncidentDateRequirement();
    validateApplicantContact();
    const createEmailDraft = () => {
      const recipient = reportForm.dataset.bureauEmail?.trim() || '';
      if (!letterText || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(recipient)) return null;
      const applicantName = document.getElementById('applicantName').value.trim().replace(/[\r\n]+/g, ' ');
      const incidentType = document.getElementById('incidentType').selectedOptions[0]?.textContent.trim() || '';
      const subject = `${copy('Cyber incident report', 'साइबर घटना रिपोर्ट')} — ${incidentType} — ${applicantName}`;
      const body = `${letterText}\n\n${copy(
        'Reminder: Attach the saved PDF and review the original evidence before sending.',
        'स्मरण: पठाउनुअघि सुरक्षित गरेको PDF संलग्न गरी मूल प्रमाण जाँच्नुहोस्।'
      )}`;
      return { recipient, subject, body };
    };
    const createEmailDraftHref = () => {
      const draft = createEmailDraft();
      if (!draft) return '';
      return `https://mail.google.com/mail/?view=cm&fs=1&to=${encodeURIComponent(draft.recipient)}&su=${encodeURIComponent(draft.subject)}&body=${encodeURIComponent(draft.body)}`;
    };
    const setReportActionsEnabled = (enabled) => {
      reportActionsReady = enabled;
      copyButton.disabled = !enabled;
      downloadButton.disabled = !enabled;
      printButton.disabled = !enabled;
      const selectedFiles = Array.from(fileInput.files || []);
      const hasShareableFiles = selectedFiles.length > 0
        && typeof navigator.share === 'function'
        && typeof navigator.canShare === 'function'
        && navigator.canShare({ files: selectedFiles });
      shareButton.disabled = !enabled || !accuracyConfirm.checked || !emailConsent.checked || !hasShareableFiles;
      if (!enabled || !accuracyConfirm.checked || !emailConsent.checked) {
        emailButton.removeAttribute('href');
        emailButton.setAttribute('aria-disabled', 'true');
        emailButton.tabIndex = -1;
        return;
      }
      const emailDraftHref = createEmailDraftHref();
      if (!emailDraftHref) {
        emailButton.removeAttribute('href');
        emailButton.setAttribute('aria-disabled', 'true');
        emailButton.tabIndex = -1;
        emailButton.title = copy('The Cyber Bureau email address is not configured.', 'साइबर ब्युरोको इमेल ठेगाना कन्फिगर गरिएको छैन।');
        return;
      }
      emailButton.href = emailDraftHref;
      emailButton.setAttribute('aria-disabled', 'false');
      emailButton.tabIndex = 0;
      emailButton.removeAttribute('title');
    };

    const markDraftOutdated = () => {
      if (reportPaper.hidden) return;
      draftGeneration += 1;
      setReportActionsEnabled(false);
      reviewPanel.hidden = true;
      accuracyConfirm.checked = false;
      emailConsent.checked = false;
      draftStatus.textContent = copy(
        'Details changed. Create and review the report again before using its actions.',
        'विवरण परिवर्तन भयो। रिपोर्टका विकल्प प्रयोग गर्नुअघि रिपोर्ट फेरि तयार गरी समीक्षा गर्नुहोस्।'
      );
    };
    reportForm.addEventListener('input', markDraftOutdated);
    reportForm.addEventListener('change', markDraftOutdated);
    const updateEmailConsent = () => setReportActionsEnabled(reportActionsReady);
    accuracyConfirm.addEventListener('change', updateEmailConsent);
    emailConsent.addEventListener('change', updateEmailConsent);

    signatureInput?.addEventListener('change', () => {
      const file = Array.from(fileInput.files || [])[Number(signatureInput.value)];
      signatureStatus.textContent = file
        ? `${file.name} · ${copy('This image will appear in the letter; use Share report + evidence to include the original file.', 'यो तस्बिर पत्रमा देखिनेछ; मूल फाइल संलग्न गर्न Share report + evidence प्रयोग गर्नुहोस्।')}`
        : '';
    });

    fileInput?.addEventListener('change', async () => {
      const currentSelection = ++selectionId;
      fingerprints = [];
      hashingEvidence = false;
      markDraftOutdated();
      hashList.replaceChildren();
      const files = Array.from(fileInput.files || []);
      signatureInput.replaceChildren(new Option(
        copy('No signature image selected', 'हस्ताक्षरको तस्बिर छानिएको छैन'),
        ''
      ));
      signatureInput.disabled = true;
      signatureStatus.textContent = '';
      if (!files.length) {
        markDraftOutdated();
        if (reportPaper.hidden) hashStatus.textContent = '';
        return;
      }
      const totalFileSize = files.reduce((total, file) => total + file.size, 0);
      if (files.length > evidenceFileCountLimit
        || files.some((file) => file.size > evidenceFileSizeLimit)
        || totalFileSize > evidenceTotalSizeLimit) {
        hashStatus.textContent = copy(
          'Choose up to 10 files, each 10 MB or smaller and 25 MB total.',
          '१० वटासम्म फाइल छान्नुहोस्; प्रत्येक १० MB वा सोभन्दा सानो र जम्मा २५ MB सम्म।'
        );
        markDraftOutdated();
        return;
      }
      hashingEvidence = true;
      hashStatus.textContent = copy('Hashing selected files in this browser…', 'यस ब्राउजरमा फाइल ह्यास हुँदैछ…');
      try {
        const hashedFiles = [];
        for (const file of files) {
          const hash = await window.sha256File(file);
          if (currentSelection !== selectionId) return;
          hashedFiles.push({ name: file.name, size: file.size, hash });
        }
        fingerprints = hashedFiles;
        hashingEvidence = false;
        files.forEach((file, index) => {
          if (!isSupportedSignature(file) || file.size > signatureSizeLimit) return;
          signatureInput.add(new Option(`${file.name} · ${formatBytes(file.size)}`, String(index)));
        });
        signatureInput.disabled = signatureInput.options.length === 1;
        fingerprints.forEach((item) => {
          const row = document.createElement('div');
          row.className = 'dp-hash-item';
          const title = document.createElement('strong');
          title.textContent = `${item.name} · ${formatBytes(item.size)}`;
          const value = document.createElement('span');
          value.textContent = `SHA-256: ${item.hash}`;
          row.append(title, value);
          hashList.append(row);
        });
        if (reportPaper.hidden) {
          hashStatus.textContent = copy('Hashes generated locally. Files were not uploaded.', 'स्थानीय रूपमा ह्यास बनाइयो। फाइल अपलोड भएन।');
        } else {
          markDraftOutdated();
        }
      } catch (error) {
        if (currentSelection !== selectionId) return;
        hashingEvidence = false;
        hashStatus.textContent = `${copy('File hashing failed: ', 'फाइल ह्यास गर्न सकिएन: ')}${error.message}`;
      }
    });

    reportForm.addEventListener('submit', (event) => {
      event.preventDefault();
      validateApplicantContact();
      if (!contactInput.checkValidity()) {
        contactInput.reportValidity();
        contactInput.focus();
        return;
      }
      const selectedEvidenceFiles = Array.from(fileInput.files || []);
      const signatureIndex = signatureInput.value === '' ? -1 : Number(signatureInput.value);
      const signatureFile = Number.isInteger(signatureIndex) && signatureIndex >= 0
        ? selectedEvidenceFiles[signatureIndex] || null
        : null;
      if (hashingEvidence || selectedEvidenceFiles.length !== fingerprints.length) {
        draftStatus.textContent = copy(
          'Wait for evidence checks to finish, or remove files that could not be fingerprinted, then try again.',
          'प्रमाण जाँच पूरा हुन पर्खनुहोस् वा फिङ्गरप्रिन्ट बन्न नसकेका फाइल हटाएर फेरि प्रयास गर्नुहोस्।'
        );
        fileInput.focus();
        return;
      }
      const incidentDate = incidentDateUnknown.checked ? '' : incidentDateInput.value;
      const incidentDateValue = incidentDate ? new Date(incidentDate) : null;
      if (incidentDateValue && incidentDateValue.getTime() > Date.now()) {
        incidentDateInput.setCustomValidity(copy('The incident date cannot be in the future.', 'घटनाको मिति भविष्यको हुन सक्दैन।'));
        incidentDateInput.reportValidity();
        incidentDateInput.focus();
        return;
      }
      incidentDateInput.setCustomValidity('');
      const applicantName = document.getElementById('applicantName').value.trim();
      const applicantContact = contactInput.value.trim();
      const applicantLocation = document.getElementById('applicantLocation').value.trim();
      const incidentTypeSelect = document.getElementById('incidentType');
      const incidentType = incidentTypeSelect.selectedOptions[0]?.textContent.trim() || incidentTypeSelect.value;
      const incidentOutcomeSelect = document.getElementById('incidentOutcome');
      const incidentOutcome = incidentOutcomeSelect.selectedOptions[0]?.textContent.trim() || '';
      const incidentPlatform = document.getElementById('incidentPlatform').value.trim();
      const incidentLoss = document.getElementById('incidentLoss').value.trim();
      const narrative = document.getElementById('incidentNarrative').value.trim();
      const actionsTaken = document.getElementById('actionsTaken').value.trim();
      const notProvided = copy('Not provided', 'उल्लेख गरिएको छैन');
      const dateText = incidentDateUnknown.checked
        ? copy('Unknown; applicant could not provide it', 'थाहा छैन; उजुरीकर्ताले दिन सक्नुभएन')
        : incidentDate
        ? incidentDateValue.toLocaleString(isNepali ? 'ne-NP' : 'en-GB', { dateStyle: 'long', timeStyle: 'short' })
        : notProvided;
      const preparedDate = new Date().toLocaleDateString(isNepali ? 'ne-NP' : 'en-GB', {
        year: 'numeric',
        month: 'long',
        day: 'numeric',
      });
      reportLetterDate.textContent = preparedDate;
      const evidenceText = fingerprints.length
        ? fingerprints.map((file) => `- ${file.name.replace(/[\r\n]/g, ' ')} (${formatBytes(file.size)})\n  SHA-256: ${file.hash}`).join('\n')
        : copy('No evidence files selected.', 'कुनै प्रमाण फाइल छानिएको छैन।');
      const signatureMarker = signatureFile
        ? copy('[Uploaded signature image]', '[अपलोड गरिएको हस्ताक्षर तस्बिर]')
        : `${copy('Signature', 'हस्ताक्षर')}: ______________________________`;
      const letterLines = [
        copy('To,', 'प्रति,'),
        copy('The Cyber Bureau', 'साइबर ब्युरो'),
        copy('Nepal Police', 'नेपाल प्रहरी'),
        copy('Kathmandu, Nepal', 'काठमाडौं, नेपाल'),
        '',
        `${copy('Subject', 'विषय')}: ${copy('Request to report a digital incident and seek assistance', 'डिजिटल घटनाको उजुरी तथा सहयोगका लागि अनुरोध')}`,
        '',
        copy('Respected Sir/Madam,', 'महोदय/महोदया,'),
        '',
        copy(
          'I respectfully submit this report about a cyber incident or suspicious contact. The reported outcome below reflects my experience.',
          'साइबर घटना वा शङ्कास्पद सम्पर्कबारे यो रिपोर्ट विनम्रतापूर्वक पेश गर्दछु। तल उल्लेख गरिएको परिणाम मेरो अनुभवमा आधारित छ।'
        ),
        '',
        `${copy('Applicant name', 'उजुरीकर्ताको नाम')}: ${applicantName || notProvided}`,
        `${copy('Contact phone or email', 'सम्पर्क फोन वा इमेल')}: ${applicantContact || notProvided}`,
        `${copy('District / municipality', 'जिल्ला / नगरपालिका')}: ${applicantLocation || notProvided}`,
        '',
        copy('Incident details', 'घटनाको विवरण'),
        `${copy('Approximate date and time', 'घटनाको अनुमानित मिति र समय')}: ${dateText}`,
        `${copy('Incident type', 'घटनाको प्रकार')}: ${incidentType}`,
        `${copy('Reported outcome (as selected by the applicant)', 'उजुरीकर्ताले छानेको परिणाम')}: ${incidentOutcome}`,
        `${copy('Platform or service', 'प्लेटफर्म वा सेवा')}: ${incidentPlatform || notProvided}`,
        `${copy('Approximate financial loss', 'अनुमानित आर्थिक क्षति')}: ${incidentLoss || notProvided}`,
        '',
        copy('Description of what happened', 'के भएको थियो भन्ने विवरण'),
        narrative,
        '',
        copy('Steps already taken', 'पहिले नै चालिएका कदम'),
        actionsTaken || notProvided,
        '',
        copy('Evidence file inventory and SHA-256 fingerprints (attach/share originals with this report)', 'प्रमाण फाइलको सूची र SHA-256 फिङ्गरप्रिन्ट (मूल फाइल रिपोर्टसँग संलग्न/साझा गर्नुहोस्)'),
        evidenceText,
        '',
        copy(
          'I request that the Cyber Bureau review this report and advise me on the appropriate next steps through its official process. I can provide original records through the official submission channel.',
          'यो विवरण जाँच गरी आधिकारिक प्रक्रियाबाट उपयुक्त अर्को कदमबारे जानकारी दिन साइबर ब्युरोलाई अनुरोध गर्दछु। आधिकारिक माध्यमबाट मागिएमा म मूल प्रमाण उपलब्ध गराउन सक्छु।'
        ),
        '',
        copy('I confirm that the information above is true to the best of my knowledge.', 'माथि दिएको जानकारी मेरो जानकारीअनुसार सही रहेको पुष्टि गर्दछु।'),
        '',
        copy('Sincerely,', 'भवदीय,'),
        '',
      ];
      const signatureLineIndex = letterLines.length;
      const currentGeneration = ++draftGeneration;
      letterLines.push(
        signatureMarker,
        applicantName || copy('[Your full name]', '[तपाईंको पूरा नाम]'),
        `${copy('Contact', 'सम्पर्क')}: ${applicantContact || notProvided}`,
        `${copy('Date', 'मिति')}: ${preparedDate}`,
        '',
        copy('Applicant-prepared draft. This is not a government-issued letter or proof that a complaint has been filed.', 'उजुरीकर्ताले तयार गरेको मस्यौदा। यो सरकारी निकायले जारी गरेको पत्र वा उजुरी दर्ता भएको प्रमाण होइन।'),
      );
      letterText = letterLines.join('\n');
      output.replaceChildren();
      if (signatureObjectUrl) URL.revokeObjectURL(signatureObjectUrl);
      signatureObjectUrl = '';
      if (signatureFile) {
        signatureObjectUrl = URL.createObjectURL(signatureFile);
        const signatureImage = document.createElement('img');
        signatureImage.className = 'dp-report-signature-image';
        signatureImage.alt = copy('Uploaded applicant signature', 'उजुरीकर्ताको अपलोड गरिएको हस्ताक्षर');
        signatureImage.addEventListener('load', () => {
          if (currentGeneration !== draftGeneration) return;
          setReportActionsEnabled(true);
          signatureStatus.textContent = copy(
            'Signature photo is ready in the preview and print.',
            'हस्ताक्षरको फोटो पूर्वावलोकन र प्रिन्टमा तयार छ।'
          );
        }, { once: true });
        signatureImage.addEventListener('error', () => {
          if (currentGeneration !== draftGeneration) return;
          signatureStatus.textContent = copy(
            'This browser could not open the selected photo. Choose a different image, such as JPEG or PNG.',
            'यो ब्राउजरले छानिएको फोटो खोल्न सकेन। JPEG वा PNG जस्तो अर्को तस्बिर छान्नुहोस्।'
          );
          draftStatus.textContent = copy(
            'The signature photo could not be loaded. The report actions are unavailable until you choose another image and recreate the draft.',
            'हस्ताक्षरको फोटो लोड भएन। अर्को तस्बिर छानेर मस्यौदा पुनः नबनाएसम्म रिपोर्टका विकल्प उपलब्ध हुँदैनन्।'
          );
        }, { once: true });
        signatureImage.src = signatureObjectUrl;
        output.append(
          document.createTextNode(letterLines.slice(0, signatureLineIndex).join('\n')),
          signatureImage,
          document.createTextNode(`\n\n${letterLines.slice(signatureLineIndex + 1).join('\n')}`)
        );
        signatureStatus.textContent = copy(
          'Signature image included in the preview and print; text copies use a placeholder.',
          'हस्ताक्षरको तस्बिर पूर्वावलोकन र प्रिन्टमा समावेश छ; टेक्स्ट प्रतिलिपिमा सङ्केत मात्र हुन्छ।'
        );
      } else {
        output.textContent = letterText;
        signatureStatus.textContent = '';
      }
      reportPaper.hidden = false;
      output.hidden = false;
      document.getElementById('reportEmpty').hidden = true;
      reviewPanel.hidden = false;
      accuracyConfirm.checked = false;
      emailConsent.checked = false;
      verificationStatus.classList.toggle('is-caution', incidentOutcomeSelect.value === 'suspicious_only');
      verificationStatus.textContent = incidentOutcomeSelect.value === 'suspicious_only'
        ? copy(
          'Suspicious contact only: no direct loss or harm is reported. This is not a finding that fraud occurred.',
          'शङ्कास्पद सम्पर्क मात्र: प्रत्यक्ष क्षति वा हानि उल्लेख छैन। यो ठगी भएको निष्कर्ष होइन।'
        )
        : copy(
          'Local screening complete: the report is ready for your review, but this does not verify that fraud occurred.',
          'स्थानीय जाँच पूरा भयो: रिपोर्ट तपाईंको समीक्षाका लागि तयार छ, तर यसले ठगी भएको प्रमाणित गर्दैन।'
        );
      const checkLines = [
        copy('Required applicant, contact, incident type, outcome, and narrative details are present.', 'आवश्यक उजुरीकर्ता, सम्पर्क, घटना प्रकार, परिणाम र विवरण उपलब्ध छन्।'),
        incidentDateUnknown.checked
          ? copy('The incident date is explicitly marked as unknown.', 'घटनाको मिति थाहा नभएको स्पष्ट रूपमा उल्लेख गरिएको छ।')
          : copy('The incident date is present and is not in the future.', 'घटनाको मिति उपलब्ध छ र भविष्यको होइन।'),
        copy(`Reported outcome: ${incidentOutcome}. This is applicant-provided information, not independently verified.`, `उल्लेख गरिएको परिणाम: ${incidentOutcome}. यो उजुरीकर्ताले दिएको जानकारी हो, स्वतन्त्र रूपमा प्रमाणित गरिएको होइन।`),
        fingerprints.length
          ? copy(`${fingerprints.length} evidence file(s) fingerprinted locally; include the originals when sharing or attach them to the Gmail draft.`, `${fingerprints.length} प्रमाण फाइलको फिङ्गरप्रिन्ट स्थानीय रूपमा बनाइयो; साझा गर्दा मूल फाइल समावेश गर्नुहोस् वा Gmail मस्यौदामा संलग्न गर्नुहोस्।`)
          : copy('No evidence file was selected. You may still prepare a report; attach evidence separately if available.', 'कुनै प्रमाण फाइल छानिएको छैन। रिपोर्ट तयार गर्न सकिन्छ; उपलब्ध भए प्रमाण छुट्टै संलग्न गर्नुहोस्।'),
      ];
      verificationChecks.replaceChildren(...checkLines.map((line) => {
        const item = document.createElement('li');
        item.textContent = line;
        return item;
      }));
      setReportActionsEnabled(!signatureFile);
      const preparedMessage = copy('Complaint letter draft prepared in this browser only.', 'उजुरी पत्रको मस्यौदा यस ब्राउजरमा मात्र तयार भयो।');
      hashStatus.textContent = fingerprints.length
        ? copy('Evidence fingerprints are ready.', 'प्रमाण फाइलका फिङ्गरप्रिन्ट तयार छन्।')
        : '';
      draftStatus.textContent = preparedMessage;
    });

    copyButton?.addEventListener('click', async () => {
      try {
        await navigator.clipboard.writeText(letterText);
        draftStatus.textContent = copy('Letter copied to clipboard.', 'पत्र क्लिपबोर्डमा प्रतिलिपि गरियो।');
      } catch (error) {
        draftStatus.textContent = `${copy('Clipboard access failed: ', 'क्लिपबोर्ड पहुँच असफल: ')}${error.message}`;
      }
    });

    downloadButton?.addEventListener('click', () => {
      const url = URL.createObjectURL(new Blob([letterText], { type: 'text/plain;charset=utf-8' }));
      const anchor = document.createElement('a');
      anchor.href = url;
      anchor.download = 'cyber-bureau-complaint-letter-draft.txt';
      document.body.append(anchor);
      anchor.click();
      anchor.remove();
      window.setTimeout(() => URL.revokeObjectURL(url), 1000);
      draftStatus.textContent = copy('Letter downloaded.', 'पत्र डाउनलोड गरियो।');
    });

    printButton?.addEventListener('click', () => window.print());

    shareButton?.addEventListener('click', async () => {
      const draft = createEmailDraft();
      const files = Array.from(fileInput.files || []);
      if (!draft || !files.length || typeof navigator.share !== 'function'
        || typeof navigator.canShare !== 'function' || !navigator.canShare({ files })) {
        draftStatus.textContent = copy(
          'This browser cannot share these files directly. Open the Gmail draft and attach the selected originals manually.',
          'यो ब्राउजरले यी फाइल सिधै साझा गर्न सक्दैन। Gmail मस्यौदा खोलेर छानिएका मूल फाइल आफैँ संलग्न गर्नुहोस्।'
        );
        return;
      }
      const shareText = `${copy('Please address this report to:', 'कृपया यो रिपोर्टमा प्राप्तकर्ता राख्नुहोस्:')} ${draft.recipient}\n\n${draft.body}`;
      try {
        await navigator.share({ files, title: draft.subject, text: shareText });
        draftStatus.textContent = copy(
          'The share sheet closed. Check the selected email app, confirm the recipient and attachments, and press Send yourself.',
          'Share बन्द भयो। छानिएको इमेल एपमा प्राप्तकर्ता र संलग्नक जाँचेर आफैँ Send थिच्नुहोस्।'
        );
      } catch (error) {
        if (error.name === 'AbortError') {
          draftStatus.textContent = copy('Sharing was cancelled; no email was sent.', 'साझा गर्ने कार्य रद्द भयो; कुनै इमेल पठाइएन।');
          return;
        }
        draftStatus.textContent = `${copy('Could not share the report files: ', 'रिपोर्ट फाइल साझा गर्न सकिएन: ')}${error.message}`;
      }
    });

    emailButton?.addEventListener('click', (event) => {
      if (emailButton.getAttribute('aria-disabled') === 'true') {
        event.preventDefault();
        return;
      }
      draftStatus.textContent = copy(
        'Gmail opens with the recipient, subject, and report. Attach the saved PDF and selected original files, review the draft, and press Send yourself.',
        'प्राप्तकर्ता, विषय र रिपोर्टसहित Gmail खुल्छ। सुरक्षित PDF र छानिएका मूल फाइल संलग्न गरी मस्यौदा समीक्षा गरेर आफैँ Send थिच्नुहोस्।'
      );
    });
  }

  const mediaInput = document.getElementById('mediaFile');
  if (mediaInput) {
    let previewUrl = '';
    let mediaSelection = 0;
    let activeMediaElement = null;
    let mediaTimeoutId = 0;
    const mediaFileSizeLimit = 50 * 1024 * 1024;
    const dropzone = document.getElementById('mediaDropzone');
    const clearButton = document.getElementById('clearMedia');
    const checkStatus = document.getElementById('mediaCheckStatus');
    const preview = document.getElementById('mediaPreview');
    const result = document.getElementById('mediaTriageResult');
    const setMediaMessage = (label, message, level = 'mid') => {
      result.replaceChildren();
      const badge = document.createElement('span');
      badge.className = `dp-risk dp-risk-${level}`;
      badge.textContent = label;
      const description = document.createElement('p');
      description.textContent = message;
      result.append(badge, description);
    };
    mediaInput.addEventListener('change', async () => {
      const currentSelection = ++mediaSelection;
      const file = mediaInput.files?.[0];
      mediaInput.value = '';
      window.clearTimeout(mediaTimeoutId);
      mediaTimeoutId = 0;
      window.clearTimeout(mediaTimeoutId);
      mediaTimeoutId = 0;
      clearButton.hidden = !file;
      checkStatus.textContent = '';
      if (activeMediaElement) {
        activeMediaElement.removeAttribute('src');
        activeMediaElement.load();
        activeMediaElement = null;
      }
      if (previewUrl) URL.revokeObjectURL(previewUrl);
      previewUrl = '';
      preview.replaceChildren();
      if (!file) {
        clearButton.hidden = true;
        setMediaMessage(copy('WAITING FOR FILE', 'फाइल पर्खँदै'), copy('Select or drop a media file to inspect it locally.', 'स्थानीय रूपमा जाँच्न मिडिया फाइल छान्नुहोस् वा यहाँ छोड्नुहोस्।'), 'none');
        return;
      }
      if (file.size === 0) {
        setMediaMessage(copy('EMPTY FILE', 'खाली फाइल'), copy('Choose a non-empty image, audio, or video file.', 'खाली नभएको तस्बिर, अडियो वा भिडियो फाइल छान्नुहोस्।'));
        return;
      }
      if (file.size > mediaFileSizeLimit) {
        setMediaMessage(copy('FILE TOO LARGE', 'फाइल ठूलो भयो'), copy('Choose a media file no larger than 50 MB.', '५० MB वा सोभन्दा सानो मिडिया फाइल छान्नुहोस्।'));
        return;
      }
      const mime = file.type.toLowerCase();
      const extension = file.name.includes('.') ? file.name.split('.').pop().toLowerCase() : '';
      const extensionKind = {
        avif: 'image', bmp: 'image', gif: 'image', heic: 'image', heif: 'image',
        jpe: 'image', jpeg: 'image', jpg: 'image', png: 'image', tif: 'image',
        tiff: 'image', webp: 'image',
        aac: 'audio', flac: 'audio', m4a: 'audio', mp3: 'audio', oga: 'audio',
        ogg: 'audio', opus: 'audio', wav: 'audio', weba: 'audio',
        '3gp': 'video', avi: 'video', m4v: 'video', mkv: 'video', mov: 'video',
        mp4: 'video', mpeg: 'video', mpg: 'video', webm: 'video',
      }[extension];
      const kind = mime.startsWith('image/') ? 'image'
        : mime.startsWith('audio/') ? 'audio'
          : mime.startsWith('video/') ? 'video'
            : (!mime || mime === 'application/octet-stream') ? extensionKind : '';
      if (!kind) {
        setMediaMessage(copy('UNSUPPORTED FILE TYPE', 'असमर्थित फाइल प्रकार'), copy(
          'Choose a recognized image, audio, or video file. No media preview was generated.',
          'चिनिएको तस्बिर, अडियो वा भिडियो फाइल छान्नुहोस्। मिडिया पूर्वावलोकन बनाइएन।'
        ));
        checkStatus.textContent = copy(
          'This file type is not supported by the local media review.',
          'यो फाइल प्रकार स्थानीय मिडिया जाँचका लागि समर्थित छैन।'
        );
        return;
      }
      previewUrl = URL.createObjectURL(file);
      setMediaMessage(copy('CHECKING FILE', 'फाइल जाँच हुँदैछ'), copy(
        'Reading this file in your browser and calculating its SHA-256 fingerprint…',
        'ब्राउजरमा फाइल पढ्दै र SHA-256 फिङ्गरप्रिन्ट गणना गर्दै…'
      ));
      checkStatus.textContent = copy(
        'The file stays on this device. Larger files may take a little longer.',
        'फाइल यही उपकरणमा रहन्छ। ठूलो फाइलमा केही समय लाग्न सक्छ।'
      );
      try {
        const hash = await window.sha256File(file);
        if (currentSelection !== mediaSelection) return;
        const metadata = document.createElement('div');
        metadata.className = 'dp-file-meta';
        const info = document.createElement('span');
        info.textContent = `${copy('File', 'फाइल')}: ${file.name} · ${formatBytes(file.size)} · ${mime || copy(`Type inferred from .${extension} filename`, `.${extension} फाइलनामबाट प्रकार अनुमान गरिएको`)}`;
        const fingerprint = document.createElement('span');
        fingerprint.textContent = `SHA-256: ${hash}`;
        metadata.append(info, fingerprint);
        const copyHashButton = document.createElement('button');
        copyHashButton.type = 'button';
        copyHashButton.className = 'dp-text-button dp-copy-media-hash';
        copyHashButton.textContent = copy('Copy SHA-256 fingerprint', 'SHA-256 फिङ्गरप्रिन्ट प्रतिलिपि गर्नुहोस्');
        copyHashButton.addEventListener('click', async () => {
          try {
            await navigator.clipboard.writeText(hash);
            checkStatus.textContent = copy(
              'Fingerprint copied. Keep the original media file separately.',
              'फिङ्गरप्रिन्ट प्रतिलिपि भयो। मूल मिडिया फाइल छुट्टै सुरक्षित राख्नुहोस्।'
            );
          } catch (error) {
            checkStatus.textContent = `${copy('Could not copy the fingerprint: ', 'फिङ्गरप्रिन्ट प्रतिलिपि हुन सकेन: ')}${error.message}`;
          }
        });
        metadata.append(copyHashButton);
        if (file.lastModified > 0) {
          const timestamp = document.createElement('span');
          timestamp.textContent = `${copy('File modified (device timestamp)', 'फाइल परिमार्जित (उपकरणको समय)')}: ${new Date(file.lastModified).toLocaleString(isNepali ? 'ne-NP' : 'en-GB')}`;
          metadata.append(timestamp);
        }

        if (kind === 'image') {
          const image = new Image();
          image.alt = copy('Local preview of selected image', 'छानिएको तस्बिरको स्थानीय पूर्वावलोकन');
          image.addEventListener('load', () => {
            if (currentSelection !== mediaSelection) return;
            const dimensions = document.createElement('span');
            dimensions.textContent = `${copy('Image dimensions', 'तस्बिरको आकार')}: ${image.naturalWidth} × ${image.naturalHeight}`;
            metadata.append(dimensions);
            setMediaMessage(copy('LOCAL REVIEW COMPLETE', 'स्थानीय जाँच पूरा भयो'), copy('The file is readable; this is not an authenticity verdict.', 'फाइल पढ्न सकिन्छ; यो वास्तविकता प्रमाणीकरण होइन।'), 'none');
            checkStatus.textContent = copy(
              'The browser decoded the image and calculated its fingerprint. Readability does not prove authenticity.',
              'ब्राउजरले तस्बिर पढ्यो र फिङ्गरप्रिन्ट बनायो। पढ्न मिल्नुले वास्तविकता प्रमाणित गर्दैन।'
            );
          }, { once: true });
          image.addEventListener('error', () => {
            if (currentSelection !== mediaSelection) return;
            const failure = document.createElement('span');
            failure.textContent = copy('The browser could not preview this image.', 'ब्राउजरले यो तस्बिर पूर्वावलोकन गर्न सकेन।');
            metadata.append(failure);
            setMediaMessage(copy('PREVIEW UNAVAILABLE', 'पूर्वावलोकन उपलब्ध छैन'), copy('The browser could not decode this image. The fingerprint may still be available.', 'ब्राउजरले यो तस्बिर पढ्न सकेन। फिङ्गरप्रिन्ट भने उपलब्ध हुन सक्छ।'), 'mid');
          }, { once: true });
          image.src = previewUrl;
          preview.append(image);
        } else if (kind === 'video') {
          const video = document.createElement('video');
          activeMediaElement = video;
          video.controls = true;
          video.preload = 'metadata';
          video.addEventListener('loadedmetadata', () => {
            if (currentSelection !== mediaSelection) return;
            window.clearTimeout(mediaTimeoutId);
            mediaTimeoutId = 0;
            const duration = document.createElement('span');
            duration.textContent = `${copy('Duration', 'अवधि')}: ${Number.isFinite(video.duration) ? `${video.duration < 1 ? video.duration.toFixed(2) : Math.round(video.duration)} ${copy('seconds', 'सेकेन्ड')}` : copy('Unavailable', 'उपलब्ध छैन')}`;
            const dimensions = document.createElement('span');
            dimensions.textContent = `${copy('Video dimensions', 'भिडियोको आकार')}: ${video.videoWidth} × ${video.videoHeight} px`;
            metadata.append(duration, dimensions);
            setMediaMessage(copy('LOCAL REVIEW COMPLETE', 'स्थानीय जाँच पूरा भयो'), copy('The file is readable; this is not an authenticity verdict.', 'फाइल पढ्न सकिन्छ; यो वास्तविकता प्रमाणीकरण होइन।'), 'none');
            checkStatus.textContent = copy(
              'The browser read the video metadata and calculated its fingerprint. Readability does not prove authenticity.',
              'ब्राउजरले भिडियोको विवरण पढ्यो र फिङ्गरप्रिन्ट बनायो। पढ्न मिल्नुले वास्तविकता प्रमाणित गर्दैन।'
            );
          }, { once: true });
          video.addEventListener('error', () => {
            if (currentSelection !== mediaSelection) return;
            window.clearTimeout(mediaTimeoutId);
            mediaTimeoutId = 0;
            metadata.append(document.createTextNode(copy('The browser could not read this video.', 'ब्राउजरले यो भिडियो पढ्न सकेन।')));
            setMediaMessage(copy('PREVIEW UNAVAILABLE', 'पूर्वावलोकन उपलब्ध छैन'), copy('The browser could not read this video. The fingerprint may still be available.', 'ब्राउजरले यो भिडियो पढ्न सकेन। फिङ्गरप्रिन्ट भने उपलब्ध हुन सक्छ।'), 'mid');
          }, { once: true });
          video.src = previewUrl;
          mediaTimeoutId = window.setTimeout(() => {
            if (currentSelection !== mediaSelection) return;
            mediaTimeoutId = 0;
            metadata.append(document.createTextNode(copy('Reading video metadata timed out.', 'भिडियो विवरण पढ्ने समय सकियो।')));
            setMediaMessage(copy('PREVIEW UNAVAILABLE', 'पूर्वावलोकन उपलब्ध छैन'), copy(
              'The browser could not read video metadata in time. The fingerprint may still be available.',
              'ब्राउजरले समयमा भिडियो विवरण पढ्न सकेन। फिङ्गरप्रिन्ट भने उपलब्ध हुन सक्छ।'
            ), 'mid');
          }, 10000);
          preview.append(video);
        } else if (kind === 'audio') {
          const audio = document.createElement('audio');
          activeMediaElement = audio;
          audio.controls = true;
          audio.preload = 'metadata';
          audio.addEventListener('loadedmetadata', () => {
            if (currentSelection !== mediaSelection) return;
            window.clearTimeout(mediaTimeoutId);
            mediaTimeoutId = 0;
            const duration = document.createElement('span');
            duration.textContent = `${copy('Duration', 'अवधि')}: ${Number.isFinite(audio.duration) ? `${audio.duration < 1 ? audio.duration.toFixed(2) : Math.round(audio.duration)} ${copy('seconds', 'सेकेन्ड')}` : copy('Unavailable', 'उपलब्ध छैन')}`;
            metadata.append(duration);
            setMediaMessage(copy('LOCAL REVIEW COMPLETE', 'स्थानीय जाँच पूरा भयो'), copy('The file is readable; this is not an authenticity verdict.', 'फाइल पढ्न सकिन्छ; यो वास्तविकता प्रमाणीकरण होइन।'), 'none');
            checkStatus.textContent = copy(
              'The browser read the audio metadata and calculated its fingerprint. Readability does not prove authenticity.',
              'ब्राउजरले अडियोको विवरण पढ्यो र फिङ्गरप्रिन्ट बनायो। पढ्न मिल्नुले वास्तविकता प्रमाणित गर्दैन।'
            );
          }, { once: true });
          audio.addEventListener('error', () => {
            if (currentSelection !== mediaSelection) return;
            window.clearTimeout(mediaTimeoutId);
            mediaTimeoutId = 0;
            metadata.append(document.createTextNode(copy('The browser could not read this audio.', 'ब्राउजरले यो अडियो पढ्न सकेन।')));
            setMediaMessage(copy('PREVIEW UNAVAILABLE', 'पूर्वावलोकन उपलब्ध छैन'), copy('The browser could not read this audio. The fingerprint may still be available.', 'ब्राउजरले यो अडियो पढ्न सकेन। फिङ्गरप्रिन्ट भने उपलब्ध हुन सक्छ।'), 'mid');
          }, { once: true });
          audio.src = previewUrl;
          mediaTimeoutId = window.setTimeout(() => {
            if (currentSelection !== mediaSelection) return;
            mediaTimeoutId = 0;
            metadata.append(document.createTextNode(copy('Reading audio metadata timed out.', 'अडियो विवरण पढ्ने समय सकियो।')));
            setMediaMessage(copy('PREVIEW UNAVAILABLE', 'पूर्वावलोकन उपलब्ध छैन'), copy(
              'The browser could not read audio metadata in time. The fingerprint may still be available.',
              'ब्राउजरले समयमा अडियो विवरण पढ्न सकेन। फिङ्गरप्रिन्ट भने उपलब्ध हुन सक्छ।'
            ), 'mid');
          }, 10000);
          preview.append(audio);
        }
        preview.append(metadata);
      } catch (error) {
        if (currentSelection !== mediaSelection) return;
        setMediaMessage(copy('LOCAL CHECK FAILED', 'स्थानीय जाँच असफल'), `${copy('File inspection failed: ', 'फाइल जाँच असफल: ')}${error.message}`);
      }
    });
    clearButton.addEventListener('click', () => {
      mediaSelection += 1;
      window.clearTimeout(mediaTimeoutId);
      mediaTimeoutId = 0;
      window.clearTimeout(mediaTimeoutId);
      mediaTimeoutId = 0;
      if (activeMediaElement) {
        activeMediaElement.removeAttribute('src');
        activeMediaElement.load();
        activeMediaElement = null;
      }
      if (previewUrl) URL.revokeObjectURL(previewUrl);
      previewUrl = '';
      preview.replaceChildren();
      checkStatus.textContent = '';
      clearButton.hidden = true;
      mediaInput.value = '';
      setMediaMessage(
        copy('WAITING FOR FILE', 'फाइल पर्खँदै'),
        copy('Select or drop a media file to inspect it locally.', 'स्थानीय रूपमा जाँच्न मिडिया फाइल छान्नुहोस् वा यहाँ छोड्नुहोस्।'),
        'none'
      );
    });
    dropzone.addEventListener('click', () => mediaInput.click());
    ['dragenter', 'dragover'].forEach((eventName) => {
      dropzone.addEventListener(eventName, (event) => {
        event.preventDefault();
        dropzone.classList.add('is-dragging');
      });
    });
    ['dragleave', 'drop'].forEach((eventName) => {
      dropzone.addEventListener(eventName, (event) => {
        event.preventDefault();
        dropzone.classList.remove('is-dragging');
      });
    });
    dropzone.addEventListener('drop', (event) => {
      const file = event.dataTransfer?.files?.[0] || null;
      if (!file) return;
      mediaInput.value = '';
      const transfer = new DataTransfer();
      transfer.items.add(file);
      mediaInput.files = transfer.files;
      mediaInput.dispatchEvent(new Event('change', { bubbles: true }));
    });
    window.addEventListener('pagehide', () => {
      window.clearTimeout(mediaTimeoutId);
      if (activeMediaElement) activeMediaElement.removeAttribute('src');
      if (previewUrl) URL.revokeObjectURL(previewUrl);
    }, { once: true });
  }

  const quiz = document.getElementById('quizApp');
  if (quiz) {
    const nepali = quiz.dataset.language === 'np';
    const questions = nepali ? [
      { question: 'अपरिचित व्यक्तिले फोन गरेर OTP र MPIN मागेमा के गर्नुहुन्छ?', answers: ['फोन गर्ने व्यक्तिलाई दिन्छु', 'फोन काट्छु र आधिकारिक एप/नम्बरबाट संस्थालाई सम्पर्क गर्छु', 'पहिले एउटा OTP मात्र दिन्छु'], correct: 1, why: 'आधिकारिक संस्थाले फोन वा च्याटमा तपाईंको OTP/MPIN माग्दैन।' },
      { question: 'eSewa KYC भन्दै आएको सन्देशमा अपरिचित लिंक छ। सबैभन्दा सुरक्षित कदम?', answers: ['लिंक खोलेर लगइन गर्ने', 'लिंक अरूलाई पठाएर सोध्ने', 'आधिकारिक एप आफैँ खोलेर सूचना जाँच्ने'], correct: 2, why: 'सन्देशको लिंक होइन, तपाईंले पहिलेदेखि प्रयोग गर्ने आधिकारिक एपबाट जाँच्नुहोस्।' },
      { question: 'भुक्तानीको स्क्रिनसट देखियो। पैसा आएको पुष्टि कसरी गर्ने?', answers: ['स्क्रिनसटमा भर पर्ने', 'आफ्नो भुक्तानी एपको कारोबार इतिहास हेर्ने', 'पठाउने व्यक्तिले भनेको मान्ने'], correct: 1, why: 'आफ्नो खाताको आधिकारिक कारोबार इतिहास नै जाँच्नुहोस्।' },
      { question: 'सहायता भन्दै कल गर्ने व्यक्तिले AnyDesk स्थापना गर्न भन्यो।', answers: ['स्थापना गरेर फोन गर्नेको निर्देशन मान्ने', 'स्थापना नगर्ने र आधिकारिक सहायता माध्यममा आफैँ सम्पर्क गर्ने', 'फोन गर्ने व्यक्तिलाई MPIN पठाउने'], correct: 1, why: 'रिमोट पहुँच एपले फोन गर्ने व्यक्तिलाई तपाईंको उपकरण नियन्त्रण गर्न दिन सक्छ।' },
      { question: 'शङ्कास्पद सन्देश उजुरीका लागि सुरक्षित गर्ने सबैभन्दा राम्रो तरिका?', answers: ['मूल सन्देश र विवरण सुरक्षित राख्ने; पासवर्ड/OTP नपठाउने', 'प्रमाण मात्र मेटाउने', 'सबै सामाजिक सञ्जालमा सार्वजनिक गर्ने'], correct: 0, why: 'मूल प्रमाण सुरक्षित राख्नुहोस् र संवेदनशील लगइन विवरण साझा नगर्नुहोस्।' },
      { question: 'सन्देशमा QR स्क्यान गरेर वालेट PIN लेखेपछि मात्र फिर्ता रकम पाइन्छ भनिएको छ। के गर्नुहुन्छ?', answers: ['QR स्क्यान गरी PIN राख्ने', 'लिंक नखोली आधिकारिक एपबाट फिर्ता पुष्टि गर्ने', 'आफ्नो OTP र PIN पठाउने'], correct: 1, why: 'फिर्ता रकम पुष्टि गर्न आधिकारिक एप आफैँ खोल्नुहोस्; QR वा लिंकमा PIN नराख्नुहोस्।' },
      { question: 'क्याफेको सार्वजनिक Wi-Fi पोर्टलले बैंक पासवर्ड माग्छ। के गर्नुहुन्छ?', answers: ['पासवर्ड नदिने र सुरक्षित जडान वा मोबाइल डेटा प्रयोग गर्ने', 'लगइन गर्न बैंक पासवर्ड राख्ने', 'क्याफेका कर्मचारीलाई पासवर्ड पठाउने'], correct: 0, why: 'सार्वजनिक Wi-Fi पोर्टलमा बैंक वा वालेटको पासवर्ड कहिल्यै नराख्नुहोस्।' },
      { question: 'तपाईंले नमागेको खाता लगइन कोड आयो। सुरक्षित कदम के हो?', answers: ['कोड पठाउनेलाई फिर्ता पठाउने', 'कोड गोप्य राख्ने र आधिकारिक एपबाट खाता सुरक्षा जाँच्ने', 'कोड सामाजिक सञ्जालमा राख्ने'], correct: 1, why: 'अचानक आएको कोड अरूलाई नदिनुहोस्; आधिकारिक एप वा वेबसाइटबाट सुरक्षा जाँच्नुहोस्।' },
      { question: 'अन्तर्वार्ता पक्का गर्न जागिर दिने व्यक्तिले पहिले शुल्क तिर्न भन्यो। के गर्नुहुन्छ?', answers: ['शुल्क तिर्नुअघि कम्पनीको आधिकारिक माध्यमबाट पुष्टि गर्ने', 'तुरुन्त पैसा पठाउने', 'नागरिकता र बैंक विवरण पठाउने'], correct: 0, why: 'सन्देशमा दिइएको सम्पर्कमा निर्भर नभई कम्पनीको आधिकारिक सम्पर्कबाट अवसर पुष्टि गर्नुहोस्।' },
      { question: 'अनलाइन खाताका लागि सुरक्षित पासवर्ड छान्ने राम्रो तरिका कुन हो?', answers: ['सबै खातामा एउटै छोटो पासवर्ड राख्ने', 'लामो, फरक पासफ्रेज प्रयोग गरी पासवर्ड म्यानेजरमा राख्ने', 'नाम र जन्ममिति जोड्ने'], correct: 1, why: 'हरेक खाताका लागि लामो र फरक पासवर्ड प्रयोग गर्नुहोस्; पासवर्ड म्यानेजरले सुरक्षित राख्न मद्दत गर्छ।' },
    ] : [
      { question: 'A caller claiming to be support asks for your OTP and MPIN. What do you do?', answers: ['Share them with the caller', 'End the call and contact the service through its official app or number', 'Share just one OTP first'], correct: 1, why: 'Legitimate services do not ask you to disclose OTPs or MPINs over a call or chat.' },
      { question: 'An eSewa KYC message contains an unfamiliar link. What is safest?', answers: ['Open it and sign in', 'Forward it to others to ask', 'Open the official app yourself and check for an alert'], correct: 2, why: 'Check through the official app you already use, not a link in an unsolicited message.' },
      { question: 'Someone sends a payment screenshot. How do you confirm the money arrived?', answers: ['Trust the screenshot', 'Check the transaction history in your own payment app', 'Take the sender’s word for it'], correct: 1, why: 'Verify payment in your own official account transaction history.' },
      { question: 'A caller offering support asks you to install AnyDesk.', answers: ['Install it and follow their instructions', 'Do not install it; contact support through an official channel yourself', 'Send the caller your MPIN'], correct: 1, why: 'Remote-access apps can allow a caller to control your device.' },
      { question: 'What is a safer way to preserve a suspicious message for reporting?', answers: ['Keep the original message and details; never share passwords or OTPs', 'Delete all evidence', 'Post everything publicly on social media'], correct: 0, why: 'Preserve original evidence and do not expose sensitive login information.' },
      { question: 'A message says to scan a QR code and enter your wallet PIN to receive a refund. What should you do?', answers: ['Scan it and enter your PIN', 'Open the official app yourself to check the refund', 'Send the sender your OTP and PIN'], correct: 1, why: 'Check refunds in the official app; never enter a PIN on an unsolicited QR page or link.' },
      { question: 'A cafe public Wi-Fi portal asks for your bank password. What is safest?', answers: ['Do not enter it; use a trusted connection or mobile data', 'Enter it to get online', 'Send it to the cafe staff'], correct: 0, why: 'Never enter bank or wallet passwords into a public Wi-Fi sign-in page.' },
      { question: 'You receive a login code that you did not request. What should you do?', answers: ['Send the code back to the person who asks', 'Keep it secret and check account security through the official app', 'Post it on social media'], correct: 1, why: 'Never share unexpected codes; review your account using its official app or site.' },
      { question: 'A recruiter asks for an upfront fee to confirm a job interview. What is safest?', answers: ['Verify the offer through the employer’s official contact before paying', 'Send the money right away', 'Send your ID and bank details'], correct: 0, why: 'Verify job offers independently through an official contact, not details in the message.' },
      { question: 'What is a safer way to create passwords for your online accounts?', answers: ['Reuse one short password everywhere', 'Use a long, unique passphrase and store it in a password manager', 'Combine your name and birth date'], correct: 1, why: 'Use a long, unique password for each account; a password manager can help keep them safe.' },
    ];
    const questionOutput = document.getElementById('quizQuestion');
    const answersOutput = document.getElementById('quizAnswers');
    const progressOutput = document.getElementById('quizProgress');
    const feedback = document.getElementById('quizFeedback');
    const scoreOutput = document.getElementById('quizScore');
    const nextButton = document.getElementById('quizNext');
    const complete = document.getElementById('quizComplete');
    const resultOutput = document.getElementById('quizResult');
    const restartButton = document.getElementById('quizRestart');
    const progressTrack = document.getElementById('quizProgressTrack');
    const progressBar = document.getElementById('quizProgressBar');
    let current = 0;
    let score = 0;
    const renderQuestion = () => {
      const item = questions[current];
      progressOutput.textContent = copy(`Question ${current + 1} of ${questions.length}`, `प्रश्न ${current + 1} / ${questions.length}`);
      progressTrack.setAttribute('aria-valuenow', String(current + 1));
      progressBar.style.width = `${((current + 1) / questions.length) * 100}%`;
      questionOutput.textContent = item.question;
      feedback.textContent = '';
      scoreOutput.textContent = copy(`Correct answers: ${score}`, `सही उत्तर: ${score}`);
      nextButton.disabled = true;
      nextButton.hidden = false;
      complete.hidden = true;
      nextButton.textContent = current === questions.length - 1 ? copy('See results', 'नतिजा हेर्नुहोस्') : copy('Next question', 'अर्को प्रश्न');
      answersOutput.replaceChildren();
      item.answers.forEach((answer, index) => {
        const button = document.createElement('button');
        button.type = 'button';
        button.className = 'dp-quiz-answer';
        button.textContent = answer;
        button.addEventListener('click', () => {
          answersOutput.querySelectorAll('button').forEach((candidate) => { candidate.disabled = true; });
          if (index === item.correct) {
            score += 1;
            button.classList.add('is-correct');
            feedback.textContent = copy(`Correct. ${item.why}`, `सही। ${item.why}`);
          } else {
            button.classList.add('is-wrong');
            answersOutput.children[item.correct]?.classList.add('is-correct');
            feedback.textContent = copy(`Not quite. ${item.why}`, `मिलेन। ${item.why}`);
          }
          scoreOutput.textContent = copy(`Correct answers: ${score}`, `सही उत्तर: ${score}`);
          nextButton.disabled = false;
        });
        answersOutput.append(button);
      });
    };
    nextButton.addEventListener('click', () => {
      current += 1;
      if (current < questions.length) {
        renderQuestion();
        return;
      }
      questionOutput.textContent = '';
      answersOutput.replaceChildren();
      progressOutput.textContent = copy('Quiz complete', 'क्विज पूरा भयो');
      feedback.textContent = '';
      scoreOutput.textContent = '';
      nextButton.hidden = true;
      complete.hidden = false;
      const resultMessage = score >= 8
        ? copy('Excellent work. Keep using official channels and protecting your accounts.', 'उत्कृष्ट। आधिकारिक माध्यम प्रयोग गर्नुहोस् र आफ्ना खाता सुरक्षित राख्नुहोस्।')
        : score >= 5
          ? copy('Good practice. Review the explanations and keep building safe habits.', 'राम्रो अभ्यास। व्याख्या पढ्नुहोस् र सुरक्षित बानी विकास गर्दै जानुहोस्।')
          : copy('Keep practicing. Review each explanation and try again.', 'अभ्यास जारी राख्नुहोस्। हरेक व्याख्या पढेर फेरि प्रयास गर्नुहोस्।');
      resultOutput.textContent = copy(`Your score: ${score} out of ${questions.length}.`, `तपाईंको स्कोर: ${questions.length} मध्ये ${score}।`) + ` ${resultMessage}`;
    });
    restartButton.addEventListener('click', () => {
      current = 0;
      score = 0;
      renderQuestion();
      questionOutput.focus();
    });
    renderQuestion();
  }

  function formatBytes(bytes) {
    if (bytes === 0) return '0 B';
    const units = ['B', 'KB', 'MB', 'GB'];
    const index = Math.min(Math.floor(Math.log(bytes) / Math.log(1024)), units.length - 1);
    return `${(bytes / (1024 ** index)).toFixed(index === 0 ? 0 : 2)} ${units[index]}`;
  }
})();
