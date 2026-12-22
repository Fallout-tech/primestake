/**
 * NextStake / Rovixo Bet - Real-Time Smooth Extrapolation Live Match Timer
 * Extrapolates in-game minutes and seconds between 10-15s API sync pulses:
 *   displaySeconds = (api_elapsed * 60) + (current_time - last_sync_timestamp)
 */
(function(window) {
  'use strict';

  const LiveTimer = {
    // Registered sync timestamps by fixture ID
    lastSyncMap: {},

    /**
     * Notify timer of a fresh server-sync timestamp for a match
     */
    updateSyncTime(matchId, apiElapsed, matchStatus) {
      this.lastSyncMap[String(matchId)] = {
        apiElapsed: parseInt(apiElapsed, 10) || 0,
        matchStatus: (matchStatus || '').toUpperCase(),
        timestamp: Date.now()
      };
    },

    /**
     * Compute real-time extrapolated minute & seconds string
     */
    getDisplay(match) {
      if (!match) return { text: '', status: 'scheduled', isHT: false, isFT: false };

      const status = (match.status || '').toLowerCase();
      const matchStatus = (match.match_status || '').toUpperCase();
      const isApi = (match.api_fixture_id != null && String(match.api_fixture_id).length > 0) || match.source === 'api';

      if (status === 'finished' || matchStatus === 'FT') {
        return { text: 'FT', status: 'finished', isHT: false, isFT: true };
      }

      if (matchStatus === 'HT') {
        return { text: 'HT', status: 'halftime', isHT: true, isFT: false };
      }

      if (status === 'scheduled') {
        const ko = match.kickoff_ts ? new Date(match.kickoff_ts).getTime() : new Date(match.kickoff_at || match.kickoff || Date.now()).getTime();
        const diffMs = ko - Date.now();
        if (diffMs > 0) {
          const mins = Math.floor(diffMs / 60000);
          const hours = Math.floor(mins / 60);
          if (mins < 60) return { text: `Starts in ${Math.max(1, mins)}m`, status: 'scheduled', isHT: false, isFT: false };
          if (hours < 24) return { text: `Starts in ${hours}h ${mins % 60}m`, status: 'scheduled', isHT: false, isFT: false };
          const kd = new Date(ko);
          return { text: kd.toLocaleDateString([], { month: 'short', day: 'numeric', hour: '2-digit', minute: '2-digit' }), status: 'scheduled', isHT: false, isFT: false };
        }
      }

      // Live match calculation
      if (isApi) {
        const syncData = this.lastSyncMap[String(match.id)];
        let baseElapsed = (match.api_elapsed != null && match.api_elapsed > 0) ? parseInt(match.api_elapsed, 10) : (parseInt(match.clock, 10) || 1);
        let lastSync = syncData ? syncData.timestamp : Date.now();
        if (syncData && syncData.apiElapsed != null) {
          baseElapsed = syncData.apiElapsed;
        }

        const deltaSec = Math.max(0, Math.floor((Date.now() - lastSync) / 1000));
        let totalSeconds = (baseElapsed * 60) + deltaSec;

        // Football bounds
        if ((match.sport || 'football') === 'football') {
          if (matchStatus === '1H' && totalSeconds > 45 * 60) {
            const added = Math.floor((totalSeconds - 45 * 60) / 60);
            return { text: `45'+${added || 1}`, status: 'live', isHT: false, isFT: false };
          }
          if (matchStatus === '2H' && totalSeconds > 90 * 60) {
            const added = Math.floor((totalSeconds - 90 * 60) / 60);
            return { text: `90'+${added || 1}`, status: 'live', isHT: false, isFT: false };
          }
        }

        const m = Math.floor(totalSeconds / 60);
        const s = totalSeconds % 60;
        const text = `${m}:${String(s).padStart(2, '0')}`;
        return { text, status: 'live', isHT: false, isFT: false, minute: m, second: s };
      }

      // Simulated match calculation
      const clock = (match.clock != null && match.clock > 0) ? parseInt(match.clock, 10) : 1;
      const duration = parseInt(match.duration_minutes, 10) || 90;
      if (clock >= duration) {
        return { text: `${duration}'+`, status: 'live', isHT: false, isFT: false };
      }
      return { text: `${clock}'`, status: 'live', isHT: false, isFT: false };
    },

    /**
     * Start smooth tick loop
     */
    init() {
      setInterval(() => {
        const cards = document.querySelectorAll('[data-api-fixture="1"], article.match');
        cards.forEach(card => {
          const mid = card.getAttribute('data-card');
          if (!mid) return;
          const clkEl = card.querySelector('[data-clk="' + mid + '"]');
          if (!clkEl) return;

          const isApi = card.getAttribute('data-api-fixture') === '1';
          const apiElapsed = parseInt(card.getAttribute('data-api-elapsed'), 10) || 0;
          const lastSync = parseInt(card.getAttribute('data-last-sync'), 10) || Date.now();
          const matchStatus = (card.getAttribute('data-match-status') || '').toUpperCase();

          if (matchStatus === 'FT') {
            clkEl.textContent = 'FT';
            clkEl.className = 'num badge-ft';
            return;
          }

          if (matchStatus === 'HT') {
            clkEl.textContent = 'HT';
            clkEl.className = 'num badge-ht';
            return;
          }

          if (isApi && apiElapsed > 0) {
            const deltaSec = Math.max(0, Math.floor((Date.now() - lastSync) / 1000));
            const totalSec = (apiElapsed * 60) + deltaSec;
            const m = Math.floor(totalSec / 60);
            const s = totalSec % 60;
            clkEl.textContent = `${m}:${String(s).padStart(2, '0')}`;
          }
        });
      }, 1000);
    }
  };

  window.LiveTimer = LiveTimer;
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', () => LiveTimer.init());
  } else {
    LiveTimer.init();
  }
})(window);

