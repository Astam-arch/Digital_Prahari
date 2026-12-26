(() => {
  const isNepali = document.documentElement.lang === 'ne';
  const copy = (en, np) => isNepali ? np : en;

  const navToggle = document.getElementById('dpNavToggle');
  const navMenu = document.getElementById('dpNavMenu');
  if (navToggle && navMenu) {
    navToggle.addEventListener('click', () => {
      const open = navMenu.classList.toggle('is-open');
      navToggle.setAttribute('aria-expanded', String(open));
    });
  }


  const escapeDomainInput = (value) => {
    let candidate = value.trim();
    if (!candidate) return '';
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

  const requestScamAnalysis = async (text, officialDomain) => {
    const response = await fetch('api/analyze.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
      body: JSON.stringify({
        text,
        official_domain: officialDomain,
        lang: isNepali ? 'np' : 'en',
      }),
      credentials: 'same-origin',
    });
    const result = await readApiJson(response);
    if (!result || !['HIGH', 'MEDIUM', 'LOW'].includes(result.level)
      || !Number.isFinite(result.score) || !Array.isArray(result.flags) || !Array.isArray(result.domains)) {
      throw new Error(copy('The analysis response was invalid.', 'विश्लेषणको प्रतिक्रिया अमान्य छ।'));
    }
    return result;
  };

  const renderRisk = (container, result) => {
    if (!container) return;
    container.replaceChildren();
    const badge = document.createElement('span');
    const level = ['HIGH', 'MEDIUM', 'LOW'].includes(result.level) ? result.level : 'MEDIUM';
    badge.className = `dp-risk ${level === 'HIGH' ? 'dp-risk-high' : level === 'MEDIUM' ? 'dp-risk-mid' : 'dp-risk-low'}`;
    badge.textContent = `${level}${Number.isFinite(result.score) ? ` (${result.score}/100)` : ''}`;
    container.append(badge);

    const flags = Array.isArray(result.flags) ? result.flags : [];
    if (flags.length) {
      const list = document.createElement('ul');
      list.className = 'dp-flag-list';
      flags.forEach((flag) => {
        const item = document.createElement('li');
        item.textContent = String(flag);
        list.append(item);
      });
      container.append(list);
    }
    if (result.advice) {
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
    const officialInput = document.getElementById('officialDomain');
    const officialDisplay = document.getElementById('officialDomainDisplay');
    const domainsOutput = document.getElementById('domainComparisons');

    const showDomains = (domains, officialDomain) => {
      if (officialDisplay) officialDisplay.textContent = officialDomain || copy('Enter a valid domain', 'वैध डोमेन लेख्नुहोस्');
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
        const row = document.createElement('div');
        row.className = `dp-domain-row ${domain.official ? 'dp-domain-safe' : 'dp-domain-warning'}`;
        const icon = document.createElement('span');
        icon.textContent = domain.official ? '✓' : '×';
        const details = document.createElement('div');
        const title = document.createElement('strong');
        title.textContent = domain.official ? copy('Matches reference domain', 'सन्दर्भ डोमेनसँग मेल') : copy('Does not match reference', 'सन्दर्भसँग मेल खाँदैन');
        const host = document.createElement('small');
        host.textContent = `${domain.host}${domain.secure ? '' : ` · ${copy('not HTTPS', 'HTTPS छैन')}`}${domain.punycode ? ' · punycode' : ''}`;
        details.append(title, host);
        row.append(icon, details);
        domainsOutput.append(row);
      });
    };

    const runAnalysis = async () => {
      const text = analyzerInput.value.trim();
      if (!text) {
        status.textContent = copy('Paste a message or URL before analyzing.', 'विश्लेषण गर्नुअघि सन्देश वा URL राख्नुहोस्।');
        analyzerInput.focus();
        return;
      }
      const officialDomain = escapeDomainInput(officialInput ? officialInput.value : '');
      if (!officialDomain) {
        status.textContent = copy('Enter a valid official website domain.', 'वैध आधिकारिक वेबसाइट डोमेन लेख्नुहोस्।');
        officialInput?.focus();
        return;
      }
      analyzeButton.disabled = true;
      if (sampleButton) sampleButton.disabled = true;
      status.textContent = copy('Checking warning signs…', 'चेतावनी संकेत जाँच हुँदैछ…');
      try {
        const data = await requestScamAnalysis(text, officialDomain);
        renderRisk(output, data);
        showDomains(data.domains, officialDomain);
        status.textContent = copy('Analysis complete. Treat these as warning signals, not a verdict.', 'विश्लेषण पूरा भयो। यी चेतावनी सङ्केत हुन्, अन्तिम निर्णय होइनन्।');
      } catch (error) {
        status.textContent = `${copy('Analysis could not be completed: ', 'विश्लेषण पूरा हुन सकेन: ')}${error.message}`;
      } finally {
        analyzeButton.disabled = false;
        if (sampleButton) sampleButton.disabled = false;
      }
    };

    const sampleButton = document.getElementById('loadScamSample');
    sampleButton?.addEventListener('click', async () => {
      sampleButton.disabled = true;
      status.textContent = copy('Loading sample…', 'नमुना लोड हुँदैछ…');
      try {
        analyzerInput.value = await loadScamSample();
        await runAnalysis();
      } catch (error) {
        status.textContent = `${copy('Sample could not be loaded: ', 'नमुना लोड गर्न सकिएन: ')}${error.message}`;
      } finally {
        sampleButton.disabled = false;
        analyzeButton.disabled = false;
      }
    });

    analyzeButton.addEventListener('click', runAnalysis);

    const slipFile = document.getElementById('slipFile');
    const slipResult = document.getElementById('slipFileResult');
    slipFile?.addEventListener('change', async () => {
      const file = slipFile.files?.[0];
      if (!file || !slipResult) return;
      slipResult.textContent = copy('Calculating a local fingerprint…', 'स्थानीय फिङ्गरप्रिन्ट गणना हुँदैछ…');
      try {
        const hash = await window.sha256File(file);
        slipResult.textContent = `${file.name} · ${formatBytes(file.size)} · SHA-256: ${hash}`;
      } catch (error) {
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
        renderRisk(result, { level: 'LOW', flags: [copy('Enter a public profile URL or message to review.', 'समीक्षा गर्न सार्वजनिक प्रोफाइल URL वा सन्देश लेख्नुहोस्।')] });
        return;
      }
      const officialHost = escapeDomainInput(knownUrl);
      const candidates = suspiciousText.match(/(?:https?:\/\/|www\.)[^\s<>"']+/gi) || [];
      const flags = [];
      let highRisk = false;
      const suspiciousHosts = [];
      candidates.forEach((candidate) => {
        const host = escapeDomainInput(candidate.replace(/[),.;!?]+$/, ''));
        if (!host) return;
        suspiciousHosts.push(host);
        if (officialHost && host !== officialHost && !host.endsWith(`.${officialHost}`)) {
          highRisk = true;
          flags.push(`${copy('Link differs from the supplied official domain: ', 'लिङ्क दिइएको आधिकारिक डोमेनभन्दा फरक छ: ')}${host}`);
        }
      });
      if (/\b(?:otp|mpin|password|verify account|send money|urgent|blocked|prize|winner)\b|ओटिपी|पासवर्ड|तुरुन्त/i.test(suspiciousText)) {
        flags.push(copy('The message includes a credential request, urgency, or reward cue.', 'सन्देशमा प्रमाणपत्र अनुरोध, हतार वा पुरस्कारको सङ्केत छ।'));
      }
      if (!officialHost && candidates.length) {
        flags.push(copy('No official reference was supplied; the link cannot be compared to the real site.', 'आधिकारिक सन्दर्भ नदिइएकाले वास्तविक साइटसँग तुलना गर्न सकिँदैन।'));
      }
      if (!flags.length) flags.push(copy('No common warning pattern was found. This does not confirm the account is genuine.', 'सामान्य चेतावनी ढाँचा भेटिएन। यसले खाता वास्तविक भएको पुष्टि गर्दैन।'));
      if (name) flags.unshift(`${copy('Claim being checked: ', 'जाँच भइरहेको दाबी: ')}${name}`);
      if (suspiciousHosts.length === 0) flags.push(copy('No URL was detected. Verify the profile using the platform’s official app.', 'URL भेटिएन। प्लेटफर्मको आधिकारिक एपबाट प्रोफाइल पुष्टि गर्नुहोस्।'));
      renderRisk(result, { level: highRisk || flags.length > 2 ? 'HIGH' : flags.length > 1 ? 'MEDIUM' : 'LOW', flags });
    });
  }

  const reportForm = document.getElementById('reportForm');
  if (reportForm) {
    const fileInput = document.getElementById('evidenceFiles');
    const hashList = document.getElementById('evidenceHashes');
    const output = document.getElementById('reportOutput');
    const copyButton = document.getElementById('copyReport');
    const downloadButton = document.getElementById('downloadReport');
    const hashStatus = document.createElement('p');
    hashStatus.className = 'dp-muted dp-small';
    hashStatus.setAttribute('aria-live', 'polite');
    hashList?.after(hashStatus);
    let fingerprints = [];
    let selectionId = 0;

    fileInput?.addEventListener('change', async () => {
      const currentSelection = ++selectionId;
      fingerprints = [];
      hashList.replaceChildren();
      const files = Array.from(fileInput.files || []);
      if (!files.length) {
        hashStatus.textContent = '';
        return;
      }
      hashStatus.textContent = copy('Hashing selected files in this browser…', 'यस ब्राउजरमा फाइल ह्यास हुँदैछ…');
      try {
        fingerprints = await Promise.all(files.map(async (file) => ({
          name: file.name,
          size: file.size,
          hash: await window.sha256File(file),
        })));
        if (currentSelection !== selectionId) return;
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
        hashStatus.textContent = copy('Hashes generated locally. Files were not uploaded.', 'स्थानीय रूपमा ह्यास बनाइयो। फाइल अपलोड भएन।');
      } catch (error) {
        if (currentSelection !== selectionId) return;
        hashStatus.textContent = `${copy('File hashing failed: ', 'फाइल ह्यास गर्न सकिएन: ')}${error.message}`;
      }
    });

    reportForm.addEventListener('submit', (event) => {
      event.preventDefault();
      const incidentDate = document.getElementById('incidentDate').value;
      const incidentTypeSelect = document.getElementById('incidentType');
      const incidentType = incidentTypeSelect.selectedOptions[0]?.textContent.trim() || incidentTypeSelect.value;
      const narrative = document.getElementById('incidentNarrative').value.trim();
      const dateText = incidentDate ? new Date(incidentDate).toLocaleString(isNepali ? 'ne-NP' : 'en-NP') : copy('Not provided', 'उल्लेख गरिएको छैन');
      const evidenceText = fingerprints.length
        ? fingerprints.map((file) => `- ${file.name} (${formatBytes(file.size)})\n  SHA-256: ${file.hash}`).join('\n')
        : copy('No evidence file fingerprint supplied.', 'प्रमाण फाइलको फिङ्गरप्रिन्ट दिइएको छैन।');
      output.value = [
        copy('NEPAL POLICE CYBER BUREAU — INCIDENT SUMMARY (DRAFT)', 'नेपाल प्रहरी साइबर ब्युरो — घटनाको विवरण (मस्यौदा)'),
        copy('Prepared on this device; this is not an official complaint.', 'यो मस्यौदा यस उपकरणमा तयार गरिएको हो; यो आधिकारिक उजुरी होइन।'),
        '',
        `${copy('Approximate date and time', 'घटनाको अनुमानित मिति र समय')}: ${dateText}`,
        `${copy('Incident type', 'घटनाको प्रकार')}: ${incidentType}`,
        '',
        copy('What happened', 'के भयो'),
        narrative || copy('No narrative supplied.', 'घटनाको विवरण दिइएको छैन।'),
        '',
        copy('Evidence fingerprints (files remain on this device)', 'प्रमाण फाइलका फिङ्गरप्रिन्ट (फाइल यस उपकरणमै रहन्छन्)'),
        evidenceText,
        '',
        copy(
          'Keep original files unchanged. Contact the Cyber Bureau through its official channels to confirm how to submit a report.',
          'मूल फाइल नबदल्नुहोस्। रिपोर्ट बुझाउने तरिका पुष्टि गर्न साइबर ब्युरोका आधिकारिक माध्यमबाट सम्पर्क गर्नुहोस्।'
        ),
        copy('Do not include passwords, OTPs, MPINs, or full payment card details.', 'पासवर्ड, OTP, MPIN वा पूरै भुक्तानी कार्ड विवरण समावेश नगर्नुहोस्।'),
        `${copy('Draft created on this device', 'यस उपकरणमा मस्यौदा बनाइएको समय')}: ${new Date().toLocaleString(isNepali ? 'ne-NP' : 'en-NP')}`,
      ].join('\n');
      copyButton.disabled = false;
      downloadButton.disabled = false;
      hashStatus.textContent = copy('Draft prepared in this browser only.', 'मस्यौदा यस ब्राउजरमा मात्र तयार भयो।');
    });

    copyButton?.addEventListener('click', async () => {
      try {
        await navigator.clipboard.writeText(output.value);
        hashStatus.textContent = copy('Draft copied to clipboard.', 'मस्यौदा क्लिपबोर्डमा प्रतिलिपि गरियो।');
      } catch (error) {
        hashStatus.textContent = `${copy('Clipboard access failed: ', 'क्लिपबोर्ड पहुँच असफल: ')}${error.message}`;
      }
    });

    downloadButton?.addEventListener('click', () => {
      const url = URL.createObjectURL(new Blob([output.value], { type: 'text/plain;charset=utf-8' }));
      const anchor = document.createElement('a');
      anchor.href = url;
      anchor.download = 'digital-prahari-report-draft.txt';
      document.body.append(anchor);
      anchor.click();
      anchor.remove();
      window.setTimeout(() => URL.revokeObjectURL(url), 1000);
    });
  }

  const mediaInput = document.getElementById('mediaFile');
  if (mediaInput) {
    let previewUrl = '';
    const preview = document.getElementById('mediaPreview');
    const result = document.getElementById('mediaTriageResult');
    const setMediaMessage = (label, message) => {
      result.replaceChildren();
      const badge = document.createElement('span');
      badge.className = 'dp-risk dp-risk-mid';
      badge.textContent = label;
      const description = document.createElement('p');
      description.textContent = message;
      result.append(badge, description);
    };
    mediaInput.addEventListener('change', async () => {
      const file = mediaInput.files?.[0];
      if (!file) return;
      if (previewUrl) URL.revokeObjectURL(previewUrl);
      previewUrl = URL.createObjectURL(file);
      preview.replaceChildren();
      setMediaMessage(copy('BASIC REVIEW ONLY', 'आधारभूत समीक्षा मात्र'), copy('No AI or deepfake verdict is available.', 'AI वा deepfake निर्णय उपलब्ध छैन।'));
      try {
        const mime = file.type || copy('Unknown file type', 'अज्ञात फाइल प्रकार');
        const hash = await window.sha256File(file);
        const metadata = document.createElement('div');
        metadata.className = 'dp-file-meta';
        const info = document.createElement('span');
        info.textContent = `${copy('File', 'फाइल')}: ${file.name} · ${formatBytes(file.size)} · ${mime}`;
        const fingerprint = document.createElement('span');
        fingerprint.textContent = `SHA-256: ${hash}`;
        metadata.append(info, fingerprint);

        if (file.type.startsWith('image/')) {
          const image = new Image();
          image.alt = copy('Local preview of selected image', 'छानिएको तस्बिरको स्थानीय पूर्वावलोकन');
          image.src = previewUrl;
          image.addEventListener('load', () => {
            const dimensions = document.createElement('span');
            dimensions.textContent = `${copy('Image dimensions', 'तस्बिरको आकार')}: ${image.naturalWidth} × ${image.naturalHeight}`;
            metadata.append(dimensions);
          }, { once: true });
          image.addEventListener('error', () => {
            const failure = document.createElement('span');
            failure.textContent = copy('The browser could not preview this image.', 'ब्राउजरले यो तस्बिर पूर्वावलोकन गर्न सकेन।');
            metadata.append(failure);
          }, { once: true });
          preview.append(image);
        } else if (file.type.startsWith('video/')) {
          const video = document.createElement('video');
          video.controls = true;
          video.preload = 'metadata';
          video.src = previewUrl;
          video.addEventListener('loadedmetadata', () => {
            const duration = document.createElement('span');
            duration.textContent = `${copy('Duration', 'अवधि')}: ${Math.round(video.duration)} ${copy('seconds', 'सेकेन्ड')}`;
            metadata.append(duration);
          }, { once: true });
          preview.append(video);
        } else if (file.type.startsWith('audio/')) {
          const audio = document.createElement('audio');
          audio.controls = true;
          audio.preload = 'metadata';
          audio.src = previewUrl;
          preview.append(audio);
        }
        preview.append(metadata);
      } catch (error) {
        setMediaMessage(copy('LOCAL CHECK FAILED', 'स्थानीय जाँच असफल'), `${copy('File inspection failed: ', 'फाइल जाँच असफल: ')}${error.message}`);
      }
    });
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
    ] : [
      { question: 'A caller claiming to be support asks for your OTP and MPIN. What do you do?', answers: ['Share them with the caller', 'End the call and contact the service through its official app or number', 'Share just one OTP first'], correct: 1, why: 'Legitimate services do not ask you to disclose OTPs or MPINs over a call or chat.' },
      { question: 'An eSewa KYC message contains an unfamiliar link. What is safest?', answers: ['Open it and sign in', 'Forward it to others to ask', 'Open the official app yourself and check for an alert'], correct: 2, why: 'Check through the official app you already use, not a link in an unsolicited message.' },
      { question: 'Someone sends a payment screenshot. How do you confirm the money arrived?', answers: ['Trust the screenshot', 'Check the transaction history in your own payment app', 'Take the sender’s word for it'], correct: 1, why: 'Verify payment in your own official account transaction history.' },
      { question: 'A caller offering support asks you to install AnyDesk.', answers: ['Install it and follow their instructions', 'Do not install it; contact support through an official channel yourself', 'Send the caller your MPIN'], correct: 1, why: 'Remote-access apps can allow a caller to control your device.' },
      { question: 'What is a safer way to preserve a suspicious message for reporting?', answers: ['Keep the original message and details; never share passwords or OTPs', 'Delete all evidence', 'Post everything publicly on social media'], correct: 0, why: 'Preserve original evidence and do not expose sensitive login information.' },
    ];
    const questionOutput = document.getElementById('quizQuestion');
    const answersOutput = document.getElementById('quizAnswers');
    const progressOutput = document.getElementById('quizProgress');
    const feedback = document.getElementById('quizFeedback');
    const scoreOutput = document.getElementById('quizScore');
    const nextButton = document.getElementById('quizNext');
    const complete = document.getElementById('quizComplete');
    let current = 0;
    let score = 0;
    const renderQuestion = () => {
      const item = questions[current];
      progressOutput.textContent = copy(`Question ${current + 1} of ${questions.length}`, `प्रश्न ${current + 1} / ${questions.length}`);
      questionOutput.textContent = item.question;
      feedback.textContent = '';
      scoreOutput.textContent = copy(`Correct answers: ${score}`, `सही उत्तर: ${score}`);
      nextButton.disabled = true;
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
      complete.textContent = copy(`You got ${score} out of ${questions.length}. Keep verifying through official channels and never share OTPs.`, `तपाईंले ${questions.length} मध्ये ${score} सही गर्नुभयो। आधिकारिक माध्यमबाट जाँच गर्नुहोस् र OTP कहिल्यै नदिनुहोस्।`);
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
