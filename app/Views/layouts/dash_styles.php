<style>
  * { box-sizing: border-box; margin: 0; padding: 0; }
  body { font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; background: #F1F5F9; color: #0F172A; }
  :focus-visible { outline: 3px solid #D97706; outline-offset: 2px; }
  a { color: inherit; text-decoration: none; }
  .ds-shell { display: grid; grid-template-columns: 272px 1fr; min-height: 100vh; }
  .ds-side { background: #FFFFFF; border-right: 1px solid #E2E8F0; display: flex; flex-direction: column; padding: 18px 14px; }
  .ds-brand { padding: 6px 10px 18px; border-bottom: 1px solid #F1F5F9; margin-bottom: 14px; display: block; }
  .ds-brand img { height: 30px; width: auto; }
  .ds-menu { display: flex; flex-direction: column; gap: 4px; flex: 1; }
  .ds-link {
    display: flex; align-items: center; gap: 10px; padding: 10px 12px; border-radius: 6px;
    font-size: 13.5px; font-weight: 500; color: #475569; cursor: pointer; border: 0; background: transparent;
    text-align: left; width: 100%; transition: background 0.14s ease, color 0.14s ease;
  }
  .ds-link:hover { background: #F1F5F9; color: #0F172A; }
  .ds-link.active { background: #EFF6FF; color: #1D4ED8; font-weight: 700; }
  .ds-link i { font-size: 17px; width: 20px; text-align: center; }
  .ds-main { display: flex; flex-direction: column; min-width: 0; }
  .ds-topbar {
    background: #FFFFFF; border-bottom: 1px solid #E2E8F0; padding: 12px 26px;
    display: flex; align-items: center; justify-content: space-between; gap: 16px; flex-wrap: wrap;
  }
  .ds-crumb { font-size: 13px; color: #64748B; display: flex; align-items: center; gap: 8px; }
  .ds-crumb strong { color: #0F172A; font-size: 15px; }
  .ds-user-bar { display: flex; align-items: center; gap: 14px; flex-wrap: wrap; font-size: 13px; }
  .ds-content { padding: 24px 26px 48px; flex: 1; }
  .ds-alert { padding: 11px 16px; border-radius: 6px; font-size: 13.5px; font-weight: 600; margin-bottom: 18px; }
  .ds-alert-ok { background: #ECFDF5; color: #065F46; border: 1px solid #A7F3D0; }
  .ds-alert-err { background: #FEF2F2; color: #991B1B; border: 1px solid #FECACA; }
  /* Image 5 Reference: Clean 4-Column Divided Enterprise Board */
  .ds-board-4 {
    display: grid; grid-template-columns: repeat(4, 1fr); background: #FFFFFF;
    border: 1px solid #E2E8F0; border-radius: 6px; overflow: hidden; margin-bottom: 24px;
  }
  .ds-board-col { padding: 22px 20px; border-right: 1px solid #E2E8F0; display: flex; flex-direction: column; justify-content: space-between; min-height: 210px; }
  .ds-board-col:last-child { border-right: 0; }
  .ds-board-title { font-size: 17px; font-weight: 700; color: #2563EB; margin-bottom: 14px; }
  .ds-board-metric { font-size: 26px; font-weight: 800; color: #0F172A; font-variant-numeric: tabular-nums; margin-bottom: 6px; }
  .ds-board-desc { font-size: 13px; color: #475569; line-height: 1.5; margin-bottom: 16px; }
  .ds-btn-blue {
    display: inline-flex; align-items: center; justify-content: center; gap: 6px;
    background: #2563EB; color: #FFFFFF; border: 0; border-radius: 5px;
    padding: 8px 14px; font-size: 13px; font-weight: 600; cursor: pointer;
  }
  .ds-btn-blue:hover { background: #1D4ED8; }
  .ds-btn-coral {
    display: inline-flex; align-items: center; justify-content: center; gap: 6px;
    background: #EF4A4B; color: #FFFFFF; border: 0; border-radius: 5px;
    padding: 8px 14px; font-size: 13px; font-weight: 600; cursor: pointer;
  }
  .ds-btn-outline {
    display: inline-flex; align-items: center; justify-content: center; gap: 6px;
    background: #FFFFFF; color: #334155; border: 1px solid #CBD5E1; border-radius: 5px;
    padding: 7px 13px; font-size: 13px; font-weight: 600; cursor: pointer;
  }
  .ds-panel { background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 6px; padding: 22px; margin-bottom: 22px; }
  .ds-table-wrap { overflow-x: auto; }
  table.ds-table { width: 100%; border-collapse: collapse; font-size: 13.5px; }
  table.ds-table th { text-align: left; padding: 10px 12px; background: #F8FAFC; border-bottom: 1px solid #E2E8F0; color: #475569; font-size: 12px; text-transform: uppercase; letter-spacing: 0.04em; }
  table.ds-table td { padding: 12px; border-bottom: 1px solid #F1F5F9; vertical-align: top; }
  .ds-in, .ds-sel, .ds-txt { width: 100%; padding: 8px 11px; border: 1px solid #CBD5E1; border-radius: 5px; font-size: 13.5px; font-family: inherit; }
  .ds-badge { display: inline-block; padding: 2px 8px; border-radius: 4px; font-size: 11.5px; font-weight: 700; }
  .ds-badge-ok { background: #DCFCE7; color: #166534; }
  .ds-badge-warn { background: #FEF3C7; color: #92400E; }
  .ds-badge-info { background: #DBEAFE; color: #1E40AF; }
  /* Chat & Camera Layouts */
  .ds-chat-box { display: grid; grid-template-columns: 240px 1fr; border: 1px solid #E2E8F0; border-radius: 6px; background: #FFFFFF; min-height: 460px; overflow: hidden; }
  .ds-chat-peers { border-right: 1px solid #E2E8F0; background: #F8FAFC; padding: 12px; }
  .ds-chat-peer { display: block; padding: 10px 12px; border-radius: 6px; margin-bottom: 6px; font-size: 13px; border: 1px solid transparent; }
  .ds-chat-peer.active { background: #FFFFFF; border-color: #2563EB; font-weight: 700; color: #1E40AF; }
  .ds-chat-stream { display: flex; flex-direction: column; height: 480px; }
  .ds-chat-msgs { flex: 1; overflow-y: auto; padding: 18px; display: flex; flex-direction: column; gap: 12px; background: #FFFFFF; }
  .ds-bubble { max-width: 78%; padding: 10px 14px; border-radius: 8px; font-size: 13.5px; line-height: 1.5; }
  .ds-bubble.admin { align-self: flex-end; background: #1E293B; color: #FFFFFF; }
  .ds-bubble.employee { align-self: flex-start; background: #F1F5F9; color: #0F172A; }
  .ds-job-chip { margin-top: 8px; padding: 9px 11px; border-radius: 6px; background: rgba(255,255,255,0.12); border: 1px solid rgba(255,255,255,0.22); font-size: 12.5px; }
  .ds-bubble.employee .ds-job-chip { background: #EFF6FF; border-color: #BFDBFE; color: #1E3A8A; }
  .ds-cam-grid { display: grid; grid-template-columns: 1.1fr 0.9fr; gap: 24px; align-items: start; }
  .ds-att-form { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; }
  .ds-chat-form { padding: 12px; border-top: 1px solid #E2E8F0; display: grid; grid-template-columns: 1.2fr 1fr auto; gap: 8px; background: #F8FAFC; }
  .ds-gmail-grid { display: grid; grid-template-columns: 1.25fr 0.75fr; gap: 20px; }
  @media (max-width: 1024px) {
    .ds-shell { grid-template-columns: 1fr; }
    .ds-side { border-right: 0; border-bottom: 1px solid #E2E8F0; }
    .ds-menu { flex-direction: row; flex-wrap: wrap; }
    .ds-link { width: auto; }
    .ds-board-4 { grid-template-columns: 1fr 1fr; }
    .ds-chat-box { grid-template-columns: 1fr; }
  }
  @media (max-width: 900px) {
    .ds-cam-grid, .ds-chat-form, .ds-gmail-grid { grid-template-columns: 1fr; }
  }
  @media (max-width: 640px) {
    .ds-board-4, .ds-att-form { grid-template-columns: 1fr; }
    .ds-board-col { border-right: 0; border-bottom: 1px solid #E2E8F0; min-height: auto; }
    .ds-content { padding: 16px; }
  }
</style>
