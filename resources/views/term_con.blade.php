@extends('layout.main')
@section('content')


  <div class="policy-wrap">
    <section class="policy" role="region" aria-labelledby="policyTitle">
      <header class="policy__header">
        <div class="policy__title" id="policyTitle">Terms & Conditions • Privacy • Security</div>
        <div class="policy__updated">Last Updated: <strong>18 August 2025</strong></div>
      </header>

      <!-- Tabs -->
      <div class="tabs">
        <div class="tab">
          <input type="radio" name="tabs" id="tab-terms" checked>
          <label for="tab-terms">Terms & Conditions</label>
          <div class="panels">
            <article id="panel-terms" class="panel" aria-labelledby="tab-terms">
              <span class="kicker"><span class="pill">Service Terms</span> Terms of using our cleaning services</span>
              <ul class="list">
                <li><strong>Booking:</strong> Orders are valid only after confirmation via SMS/email.
                  <div class="meta"><span class="badge">OTP Confirmed</span><span class="badge">Booking ID</span></div>
                </li>
                <li><strong>Payment:</strong> UPI/Card/Cash supported. Advance (10–20%) may be required. Taxes applicable.</li>
                <li><strong>Cancellation/Reschedule:</strong> Free up to 12 hours prior. Visit charge applies afterward.</li>
                <li><strong>Damage/Warranty:</strong> 48-hour service guarantee for normal cleaning. Pre-existing or structural damage not covered.</li>
                <li><strong>Safety Access:</strong> Customer responsible for safe access to tank/roof/basement and turning off electricity/water.</li>
                <li><strong>Restricted Items:</strong> Biohazard/flammable/illegal materials will not be cleaned.</li>
                <li><strong>Photo Approval:</strong> Quality assurance photos may be taken before/after (excluding personal faces).</li>
              </ul>
              <p class="note">Note: Compliance with local rules and society guidelines is required for both the customer and our team.</p>
              <div class="cta">
                <button class="btn" type="button">Book Service</button>
                <button class="btn secondary" type="button">Download PDF</button>
              </div>
            </article>
          </div>
        </div>

        <div class="tab">
          <input type="radio" name="tabs" id="tab-privacy">
          <label for="tab-privacy">Privacy Policy</label>
          <div class="panels">
            <article id="panel-privacy" class="panel" aria-labelledby="tab-privacy">
              <span class="kicker"><span class="pill">Privacy</span> Your data, our trust</span>
              <div class="grid">
                <div class="card">
                  <h2>Data We Collect</h2>
                  <ul class="list">
                    <li>Name, mobile, email, address (for service)</li>
                    <li>Service preferences, time slots</li>
                    <li>Payment reference (UPI txn ID/partial card number – full card data not stored)</li>
                    <li>Logs/cookies (essential only)</li>
                  </ul>
                </div>
                <div class="card">
                  <h2>How We Use</h2>
                  <ul class="list">
                    <li>Booking, receipt, support</li>
                    <li>Service quality improvement and fraud prevention</li>
                    <li>Compliance with legal requests</li>
                  </ul>
                </div>
                <div class="card">
                  <h2>Sharing</h2>
                  <ul class="list">
                    <li>Limited to in-house/verified partner technicians</li>
                    <li>Third-party only if legally required</li>
                  </ul>
                </div>
                <div class="card">
                  <h2>Your Rights</h2>
                  <ul class="list">
                    <li>Request data access/update/delete</li>
                    <li>Opt-out of promotional SMS/emails</li>
                  </ul>
                </div>
              </div>
              <p class="note">Sensitive payment data is never stored on our servers. Payment gateway is PCI-DSS compliant.</p>
              <div class="flags">
                <span class="flag ok">🔒 Minimal Data</span>
                <span class="flag warn">⚠️ Limited Cookies</span>
              </div>
            </article>
          </div>
        </div>

        <div class="tab">
          <input type="radio" name="tabs" id="tab-security">
          <label for="tab-security">Security</label>
          <div class="panels">
            <article id="panel-security" class="panel" aria-labelledby="tab-security">
              <span class="kicker"><span class="pill">Security</span> Website & data protection</span>
              <ul class="list">
                <li><strong>Encryption:</strong> HTTPS/TLS used.</li>
                <li><strong>Access Control:</strong> Role-based access; OTP/2FA where applicable.</li>
                <li><strong>Data Retention:</strong> Service-related data only – minimal duration, then securely deleted/anonymized.</li>
                <li><strong>Backup:</strong> Regular encrypted backups.</li>
                <li><strong>Vulnerability Management:</strong> Timely updates/patching and log monitoring.</li>
              </ul>
              <div class="flags">
                <span class="flag ok">✅ 2FA Supported</span>
                <span class="flag ok">✅ Role-based Access</span>
                <span class="flag warn">⏳ Limited Retention</span>
                <span class="flag danger">🚫 No unnecessary PII collection</span>
              </div>
              <div class="cta">
                <button class="btn" type="button">Report Security Issue</button>
                <button class="btn secondary" type="button">Responsible Disclosure</button>
              </div>
            </article>
          </div>
        </div>
      </div>

    </section>
  </div>




@endsection
