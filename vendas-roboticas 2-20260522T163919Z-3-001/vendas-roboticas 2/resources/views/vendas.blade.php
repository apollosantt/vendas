<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title>Cyber Robotics — Plataforma de Robótica Avançada</title>
<link rel="preconnect" href="https://fonts.googleapis.com"/>
<link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;600;700;900&family=Exo+2:wght@300;400;500;600&family=Share+Tech+Mono&display=swap" rel="stylesheet"/>
<style>
/* ===== CSS VARIABLES & RESET ===== */
:root {
  --bg-primary: #030712;
  --bg-secondary: #070f1f;
  --bg-card: #0c1624;
  --bg-card-hover: #111e31;
  --neon: #00bfff;
  --neon-dim: #0085b3;
  --neon-glow: rgba(0,191,255,0.15);
  --neon-glow-strong: rgba(0,191,255,0.35);
  --accent2: #00ffcc;
  --accent3: #7b4dff;
  --text-primary: #e8f4ff;
  --text-secondary: #7ea8c4;
  --text-muted: #3d6080;
  --border: rgba(0,191,255,0.12);
  --border-hover: rgba(0,191,255,0.4);
  --sidebar-w: 260px;
  --font-display: 'Orbitron', sans-serif;
  --font-body: 'Exo 2', sans-serif;
  --font-mono: 'Share Tech Mono', monospace;
  --radius: 10px;
  --radius-lg: 16px;
  --transition: 0.25s cubic-bezier(0.4,0,0.2,1);
}
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0;}
html{scroll-behavior:smooth;}
body{
  font-family:var(--font-body);
  background:var(--bg-primary);
  color:var(--text-primary);
  min-height:100vh;
  overflow-x:hidden;
  display:flex;
}
/* ===== SCROLLBAR ===== */
::-webkit-scrollbar{width:5px;height:5px;}
::-webkit-scrollbar-track{background:var(--bg-secondary);}
::-webkit-scrollbar-thumb{background:var(--neon-dim);border-radius:3px;}

/* ===== SIDEBAR ===== */
.sidebar{
  width:var(--sidebar-w);
  min-height:100vh;
  background:var(--bg-secondary);
  border-right:1px solid var(--border);
  display:flex;
  flex-direction:column;
  position:fixed;
  top:0;left:0;
  z-index:100;
  transition:transform var(--transition);
}
.sidebar-logo{
  padding:28px 24px 20px;
  border-bottom:1px solid var(--border);
}
.logo-text{
  font-family:var(--font-display);
  font-size:14px;
  font-weight:900;
  color:var(--neon);
  letter-spacing:2px;
  text-transform:uppercase;
  line-height:1.2;
  text-shadow:0 0 20px var(--neon-glow-strong);
}
.logo-sub{
  font-size:10px;
  color:var(--text-muted);
  letter-spacing:3px;
  margin-top:4px;
  font-family:var(--font-mono);
}
.logo-dot{
  display:inline-block;
  width:6px;height:6px;
  border-radius:50%;
  background:var(--accent2);
  margin-right:6px;
  animation:pulse 2s infinite;
}
@keyframes pulse{0%,100%{opacity:1;box-shadow:0 0 6px var(--accent2);}50%{opacity:0.5;box-shadow:0 0 14px var(--accent2);}}

.nav-list{
  list-style:none;
  padding:16px 0;
  flex:1;
}
.nav-item{
  margin:2px 12px;
}
.nav-link{
  display:flex;
  align-items:center;
  gap:12px;
  padding:11px 16px;
  border-radius:var(--radius);
  color:var(--text-secondary);
  text-decoration:none;
  font-size:14px;
  font-weight:500;
  letter-spacing:0.5px;
  transition:all var(--transition);
  cursor:pointer;
  border:none;
  background:none;
  width:100%;
  text-align:left;
}
.nav-link:hover,.nav-link.active{
  color:var(--neon);
  background:var(--neon-glow);
  border-left:2px solid var(--neon);
  padding-left:14px;
}
.nav-icon{font-size:18px;width:20px;text-align:center;}
.nav-badge{
  margin-left:auto;
  background:var(--neon);
  color:#000;
  font-size:10px;
  font-weight:700;
  padding:2px 7px;
  border-radius:20px;
  font-family:var(--font-mono);
}

/* User status */
.sidebar-user{
  padding:16px 20px;
  border-top:1px solid var(--border);
  display:flex;
  align-items:center;
  gap:12px;
}
.user-avatar{
  width:36px;height:36px;
  border-radius:50%;
  background:linear-gradient(135deg,var(--neon),var(--accent3));
  display:flex;align-items:center;justify-content:center;
  font-family:var(--font-display);
  font-size:12px;font-weight:700;color:#000;
  flex-shrink:0;
}
.user-name{font-size:13px;font-weight:600;color:var(--text-primary);}
.user-status{font-size:11px;color:var(--accent2);display:flex;align-items:center;gap:4px;}
.status-dot{width:6px;height:6px;border-radius:50%;background:var(--accent2);animation:pulse 2s infinite;}

/* ===== TOPBAR ===== */
.topbar{
  position:fixed;
  top:0;
  left:var(--sidebar-w);
  right:0;
  height:60px;
  background:rgba(3,7,18,0.92);
  backdrop-filter:blur(12px);
  border-bottom:1px solid var(--border);
  display:flex;
  align-items:center;
  justify-content:flex-end;
  padding:0 24px;
  gap:16px;
  z-index:90;
}
.topbar-btn{
  background:none;
  border:1px solid var(--border);
  color:var(--text-secondary);
  padding:8px 16px;
  border-radius:var(--radius);
  font-family:var(--font-body);
  font-size:13px;
  cursor:pointer;
  display:flex;align-items:center;gap:8px;
  transition:all var(--transition);
}
.topbar-btn:hover{border-color:var(--neon);color:var(--neon);}
.cart-count{
  background:var(--neon);
  color:#000;
  font-size:11px;font-weight:700;
  padding:2px 7px;border-radius:20px;
}
.hamburger{
  display:none;
  background:none;border:none;
  color:var(--text-primary);font-size:22px;cursor:pointer;
  margin-right:auto;
}

/* ===== MAIN CONTENT ===== */
.main{
  margin-left:var(--sidebar-w);
  margin-top:60px;
  flex:1;
  padding:32px 28px;
  min-height:calc(100vh - 60px);
}

/* ===== SECTIONS ===== */
.section{display:none;}
.section.active{display:block;animation:fadeIn 0.3s ease;}
@keyframes fadeIn{from{opacity:0;transform:translateY(10px);}to{opacity:1;transform:translateY(0);}}

/* ===== PAGE HEADER ===== */
.page-header{margin-bottom:32px;}
.page-title{
  font-family:var(--font-display);
  font-size:24px;font-weight:700;
  color:var(--text-primary);
  letter-spacing:1px;
  margin-bottom:6px;
}
.page-title span{color:var(--neon);text-shadow:0 0 20px rgba(0,191,255,0.5);}
.page-subtitle{color:var(--text-secondary);font-size:14px;}

/* ===== HERO ===== */
.hero{
  background:var(--bg-card);
  border:1px solid var(--border);
  border-radius:var(--radius-lg);
  padding:48px 40px;
  margin-bottom:32px;
  position:relative;
  overflow:hidden;
}
.hero::before{
  content:'';
  position:absolute;
  top:-60px;right:-60px;
  width:300px;height:300px;
  border-radius:50%;
  background:radial-gradient(circle,rgba(0,191,255,0.08) 0%,transparent 70%);
  pointer-events:none;
}
.hero-tag{
  display:inline-flex;align-items:center;gap:6px;
  background:rgba(0,191,255,0.1);
  border:1px solid rgba(0,191,255,0.3);
  color:var(--neon);
  font-size:11px;font-weight:600;
  padding:4px 12px;border-radius:20px;
  font-family:var(--font-mono);
  letter-spacing:1px;
  margin-bottom:16px;
}
.hero h1{
  font-family:var(--font-display);
  font-size:36px;font-weight:900;
  line-height:1.15;
  margin-bottom:16px;
}
.hero h1 span{
  color:var(--neon);
  text-shadow:0 0 30px rgba(0,191,255,0.6);
}
.hero p{
  color:var(--text-secondary);
  font-size:16px;line-height:1.7;
  max-width:600px;
  margin-bottom:24px;
}
.hero-btns{display:flex;gap:12px;flex-wrap:wrap;}
.btn-primary{
  background:var(--neon);
  color:#000;
  border:none;
  padding:12px 28px;
  border-radius:var(--radius);
  font-family:var(--font-body);
  font-size:14px;font-weight:700;
  cursor:pointer;
  transition:all var(--transition);
  letter-spacing:0.5px;
}
.btn-primary:hover{background:#33ccff;box-shadow:0 0 20px rgba(0,191,255,0.5);}
.btn-secondary{
  background:transparent;
  color:var(--neon);
  border:1px solid var(--neon);
  padding:12px 28px;
  border-radius:var(--radius);
  font-family:var(--font-body);
  font-size:14px;font-weight:600;
  cursor:pointer;
  transition:all var(--transition);
}
.btn-secondary:hover{background:var(--neon-glow);}

/* ===== STATS ===== */
.stats-grid{
  display:grid;
  grid-template-columns:repeat(auto-fit,minmax(160px,1fr));
  gap:16px;
  margin-bottom:32px;
}
.stat-card{
  background:var(--bg-card);
  border:1px solid var(--border);
  border-radius:var(--radius-lg);
  padding:20px;
  transition:all var(--transition);
}
.stat-card:hover{border-color:var(--border-hover);background:var(--bg-card-hover);}
.stat-value{
  font-family:var(--font-display);
  font-size:26px;font-weight:700;
  color:var(--neon);
  text-shadow:0 0 15px rgba(0,191,255,0.4);
}
.stat-label{font-size:12px;color:var(--text-muted);margin-top:4px;letter-spacing:0.5px;}

/* ===== FILTERS ===== */
.filter-bar{
  display:flex;
  gap:12px;
  flex-wrap:wrap;
  margin-bottom:24px;
  align-items:center;
}
.search-input{
  flex:1;min-width:200px;
  background:var(--bg-card);
  border:1px solid var(--border);
  color:var(--text-primary);
  padding:10px 16px;
  border-radius:var(--radius);
  font-family:var(--font-body);
  font-size:14px;
  outline:none;
  transition:border-color var(--transition);
}
.search-input:focus{border-color:var(--neon);}
.search-input::placeholder{color:var(--text-muted);}
.filter-btn{
  background:var(--bg-card);
  border:1px solid var(--border);
  color:var(--text-secondary);
  padding:10px 16px;
  border-radius:var(--radius);
  font-size:13px;font-weight:500;
  cursor:pointer;
  transition:all var(--transition);
  white-space:nowrap;
}
.filter-btn:hover,.filter-btn.active{
  border-color:var(--neon);
  color:var(--neon);
  background:var(--neon-glow);
}

/* ===== PRODUCT GRID ===== */
.products-grid{
  display:grid;
  grid-template-columns:repeat(auto-fill,minmax(240px,1fr));
  gap:20px;
}
.product-card{
  background:var(--bg-card);
  border:1px solid var(--border);
  border-radius:var(--radius-lg);
  overflow:hidden;
  transition:all var(--transition);
  display:flex;flex-direction:column;
}
.product-card:hover{
  border-color:var(--border-hover);
  transform:translateY(-3px);
  box-shadow:0 8px 30px rgba(0,191,255,0.08);
}
.product-img{
  height:160px;
  display:flex;align-items:center;justify-content:center;
  font-size:60px;
  background:linear-gradient(135deg,var(--bg-secondary),var(--bg-card));
  border-bottom:1px solid var(--border);
  position:relative;
  overflow:hidden;
}
.product-img::after{
  content:'';
  position:absolute;inset:0;
  background:radial-gradient(ellipse at center,rgba(0,191,255,0.04) 0%,transparent 70%);
}
.product-body{padding:16px;flex:1;display:flex;flex-direction:column;}
.product-tag{
  display:inline-block;
  background:rgba(0,191,255,0.1);
  color:var(--neon);
  font-size:10px;font-weight:600;
  padding:3px 10px;border-radius:20px;
  font-family:var(--font-mono);
  letter-spacing:0.5px;
  margin-bottom:8px;
}
.product-name{
  font-family:var(--font-display);
  font-size:14px;font-weight:600;
  color:var(--text-primary);
  margin-bottom:6px;
  line-height:1.3;
}
.product-desc{
  font-size:12px;
  color:var(--text-secondary);
  line-height:1.5;
  flex:1;
}
.product-footer{
  display:flex;align-items:center;justify-content:space-between;
  margin-top:14px;
  padding-top:14px;
  border-top:1px solid var(--border);
}
.product-price{
  font-family:var(--font-display);
  font-size:16px;font-weight:700;
  color:var(--neon);
  text-shadow:0 0 10px rgba(0,191,255,0.5);
}
.add-cart-btn{
  background:var(--neon);
  color:#000;
  border:none;
  padding:7px 14px;
  border-radius:8px;
  font-size:12px;font-weight:700;
  cursor:pointer;
  transition:all var(--transition);
}
.add-cart-btn:hover{background:#33ccff;box-shadow:0 0 14px rgba(0,191,255,0.5);}

/* ===== TABS ===== */
.tabs{
  display:flex;
  border-bottom:1px solid var(--border);
  margin-bottom:28px;
  gap:4px;
}
.tab-btn{
  background:none;border:none;
  color:var(--text-muted);
  padding:12px 20px;
  font-family:var(--font-body);
  font-size:14px;font-weight:500;
  cursor:pointer;
  border-bottom:2px solid transparent;
  margin-bottom:-1px;
  transition:all var(--transition);
}
.tab-btn:hover{color:var(--text-secondary);}
.tab-btn.active{color:var(--neon);border-bottom-color:var(--neon);}
.tab-content{display:none;}
.tab-content.active{display:grid;animation:fadeIn 0.3s ease;}

/* Robots grid */
.robots-grid{
  grid-template-columns:repeat(auto-fill,minmax(280px,1fr));
  gap:20px;
}
.robot-card{
  background:var(--bg-card);
  border:1px solid var(--border);
  border-radius:var(--radius-lg);
  padding:24px;
  transition:all var(--transition);
}
.robot-card:hover{border-color:var(--border-hover);background:var(--bg-card-hover);}
.robot-emoji{font-size:52px;margin-bottom:12px;display:block;}
.robot-name{
  font-family:var(--font-display);
  font-size:16px;font-weight:700;
  color:var(--text-primary);margin-bottom:6px;
}
.robot-category{
  font-size:11px;color:var(--neon);
  font-family:var(--font-mono);
  letter-spacing:1px;margin-bottom:12px;
}
.robot-specs{list-style:none;margin:12px 0;}
.robot-specs li{
  font-size:12px;color:var(--text-secondary);
  padding:4px 0;
  border-bottom:1px solid rgba(255,255,255,0.04);
  display:flex;align-items:center;gap:6px;
}
.robot-specs li::before{content:'▸';color:var(--neon);font-size:10px;}
.robot-price{
  font-family:var(--font-display);
  font-size:18px;font-weight:700;
  color:var(--neon);
  text-shadow:0 0 12px rgba(0,191,255,0.5);
  margin:12px 0;
}
.robot-btns{display:flex;gap:8px;flex-wrap:wrap;}
.btn-outline{
  flex:1;
  background:transparent;
  border:1px solid var(--neon);
  color:var(--neon);
  padding:9px 14px;
  border-radius:var(--radius);
  font-size:12px;font-weight:600;
  cursor:pointer;
  transition:all var(--transition);
  text-align:center;
}
.btn-outline:hover{background:var(--neon-glow);}

/* ===== WIZARD ===== */
.wizard-container{
  max-width:680px;
  margin:0 auto;
  background:var(--bg-card);
  border:1px solid var(--border);
  border-radius:var(--radius-lg);
  padding:40px;
}
.wizard-progress{
  display:flex;align-items:center;gap:0;
  margin-bottom:36px;
}
.progress-step{
  display:flex;flex-direction:column;align-items:center;
  flex:1;position:relative;
}
.progress-step::after{
  content:'';
  position:absolute;top:14px;left:50%;
  width:100%;height:2px;
  background:var(--border);
  z-index:0;
}
.progress-step:last-child::after{display:none;}
.step-circle{
  width:28px;height:28px;border-radius:50%;
  display:flex;align-items:center;justify-content:center;
  font-size:12px;font-weight:700;
  font-family:var(--font-mono);
  border:2px solid var(--border);
  background:var(--bg-secondary);
  color:var(--text-muted);
  position:relative;z-index:1;
  transition:all var(--transition);
}
.progress-step.done .step-circle{background:var(--neon);border-color:var(--neon);color:#000;}
.progress-step.current .step-circle{border-color:var(--neon);color:var(--neon);box-shadow:0 0 12px rgba(0,191,255,0.4);}
.step-label{font-size:10px;color:var(--text-muted);margin-top:6px;text-align:center;}
.wizard-step{display:none;}
.wizard-step.active{display:block;animation:fadeIn 0.3s ease;}
.wizard-question{
  font-family:var(--font-display);
  font-size:20px;font-weight:700;
  color:var(--text-primary);
  margin-bottom:8px;
}
.wizard-hint{color:var(--text-secondary);font-size:14px;margin-bottom:28px;}
.wizard-options{
  display:grid;
  grid-template-columns:repeat(auto-fit,minmax(140px,1fr));
  gap:14px;
}
.wizard-option{
  background:var(--bg-secondary);
  border:2px solid var(--border);
  border-radius:var(--radius-lg);
  padding:20px 14px;
  text-align:center;
  cursor:pointer;
  transition:all var(--transition);
}
.wizard-option:hover{border-color:var(--neon-dim);}
.wizard-option.selected{border-color:var(--neon);background:var(--neon-glow);}
.wizard-option-icon{font-size:36px;margin-bottom:10px;}
.wizard-option-label{font-size:13px;font-weight:600;color:var(--text-primary);}
.wizard-option-sub{font-size:11px;color:var(--text-muted);margin-top:4px;}
.wizard-nav{
  display:flex;justify-content:space-between;align-items:center;
  margin-top:32px;
}
.wizard-result{
  text-align:center;
  animation:fadeIn 0.5s ease;
}
.wizard-result-emoji{font-size:80px;margin-bottom:16px;}
.wizard-result h2{
  font-family:var(--font-display);
  font-size:22px;color:var(--neon);margin-bottom:8px;
}
.wizard-result p{color:var(--text-secondary);font-size:14px;line-height:1.6;}
.wizard-result-price{
  font-family:var(--font-display);
  font-size:28px;font-weight:700;
  color:var(--neon);
  text-shadow:0 0 20px rgba(0,191,255,0.5);
  margin:16px 0;
}

/* ===== CHAT ===== */
.chat-layout{
  display:grid;
  grid-template-columns:240px 1fr;
  height:calc(100vh - 130px);
  min-height:500px;
  gap:0;
  background:var(--bg-card);
  border:1px solid var(--border);
  border-radius:var(--radius-lg);
  overflow:hidden;
}
.chat-sidebar{
  border-right:1px solid var(--border);
  display:flex;flex-direction:column;
  background:var(--bg-secondary);
}
.chat-sidebar-header{
  padding:16px;
  border-bottom:1px solid var(--border);
  font-family:var(--font-display);
  font-size:12px;color:var(--text-muted);
  letter-spacing:1px;
}
.chat-history{flex:1;overflow-y:auto;padding:8px;}
.chat-history-item{
  padding:10px 12px;
  border-radius:var(--radius);
  cursor:pointer;
  margin-bottom:2px;
  transition:all var(--transition);
}
.chat-history-item:hover{background:rgba(0,191,255,0.06);}
.chat-history-item.active{background:var(--neon-glow);border-left:2px solid var(--neon);}
.history-title{font-size:12px;color:var(--text-primary);font-weight:500;margin-bottom:3px;}
.history-time{font-size:10px;color:var(--text-muted);font-family:var(--font-mono);}
.new-chat-btn{
  margin:12px;
  background:var(--neon);
  color:#000;border:none;
  padding:10px;border-radius:var(--radius);
  font-weight:700;font-size:13px;cursor:pointer;
  transition:all var(--transition);
}
.new-chat-btn:hover{box-shadow:0 0 16px rgba(0,191,255,0.5);}
.chat-main{display:flex;flex-direction:column;}
.chat-header{
  padding:16px 20px;
  border-bottom:1px solid var(--border);
  display:flex;align-items:center;gap:12px;
}
.chat-ai-avatar{
  width:38px;height:38px;border-radius:50%;
  background:linear-gradient(135deg,var(--neon),var(--accent3));
  display:flex;align-items:center;justify-content:center;
  font-size:18px;
}
.chat-ai-name{font-family:var(--font-display);font-size:14px;font-weight:700;}
.chat-ai-status{font-size:11px;display:flex;align-items:center;gap:4px;}
.status-online{color:var(--accent2);}
.messages-area{
  flex:1;overflow-y:auto;
  padding:20px;
  display:flex;flex-direction:column;gap:16px;
}
.msg{display:flex;gap:12px;max-width:85%;}
.msg.user{align-self:flex-end;flex-direction:row-reverse;}
.msg-avatar{
  width:32px;height:32px;border-radius:50%;
  display:flex;align-items:center;justify-content:center;
  font-size:14px;flex-shrink:0;
  margin-top:4px;
}
.msg.ai .msg-avatar{background:linear-gradient(135deg,var(--neon),var(--accent3));}
.msg.user .msg-avatar{background:var(--accent3);}
.msg-bubble{
  padding:12px 16px;
  border-radius:var(--radius-lg);
  font-size:14px;line-height:1.6;
}
.msg.ai .msg-bubble{
  background:var(--bg-secondary);
  border:1px solid var(--border);
  color:var(--text-primary);
  border-radius:4px 16px 16px 16px;
}
.msg.user .msg-bubble{
  background:var(--neon);
  color:#000;font-weight:500;
  border-radius:16px 4px 16px 16px;
}
.msg-intro{opacity:0.75;}
.chat-input-area{
  padding:16px;
  border-top:1px solid var(--border);
  display:flex;gap:10px;align-items:center;
}
.chat-input{
  flex:1;
  background:var(--bg-secondary);
  border:1px solid var(--border);
  color:var(--text-primary);
  padding:12px 18px;
  border-radius:50px;
  font-family:var(--font-body);
  font-size:14px;outline:none;
  transition:border-color var(--transition);
}
.chat-input:focus{border-color:var(--neon);}
.chat-input::placeholder{color:var(--text-muted);}
.send-btn{
  width:44px;height:44px;border-radius:50%;
  background:linear-gradient(135deg,var(--neon),var(--neon-dim));
  border:none;cursor:pointer;
  display:flex;align-items:center;justify-content:center;
  font-size:18px;
  transition:all var(--transition);
  flex-shrink:0;
}
.send-btn:hover{box-shadow:0 0 18px rgba(0,191,255,0.5);transform:scale(1.05);}
.typing-indicator{
  display:none;align-items:center;gap:4px;padding:8px 0;
}
.typing-indicator.show{display:flex;}
.typing-dot{
  width:6px;height:6px;border-radius:50%;
  background:var(--neon);
  animation:typing 1.2s infinite;
}
.typing-dot:nth-child(2){animation-delay:0.2s;}
.typing-dot:nth-child(3){animation-delay:0.4s;}
@keyframes typing{0%,80%,100%{transform:scale(0.8);opacity:0.4;}40%{transform:scale(1.1);opacity:1;}}

/* ===== CART SIDEBAR ===== */
.cart-overlay{
  display:none;position:fixed;inset:0;
  background:rgba(0,0,0,0.6);z-index:200;
  backdrop-filter:blur(4px);
}
.cart-overlay.open{display:block;}
.cart-panel{
  position:fixed;top:0;right:0;
  width:360px;height:100vh;
  background:var(--bg-secondary);
  border-left:1px solid var(--border);
  z-index:201;
  display:flex;flex-direction:column;
  transform:translateX(110%);
  transition:transform 0.35s cubic-bezier(0.4,0,0.2,1);
}
.cart-overlay.open .cart-panel{transform:translateX(0);}
.cart-header{
  padding:20px;
  border-bottom:1px solid var(--border);
  display:flex;align-items:center;justify-content:space-between;
}
.cart-title{font-family:var(--font-display);font-size:16px;font-weight:700;}
.cart-close{
  background:none;border:1px solid var(--border);
  color:var(--text-secondary);
  width:32px;height:32px;border-radius:8px;
  cursor:pointer;font-size:16px;
  transition:all var(--transition);
}
.cart-close:hover{border-color:var(--neon);color:var(--neon);}
.cart-items{flex:1;overflow-y:auto;padding:16px;}
.cart-item{
  display:flex;gap:12px;align-items:center;
  padding:12px;
  background:var(--bg-card);
  border:1px solid var(--border);
  border-radius:var(--radius);
  margin-bottom:8px;
}
.cart-item-emoji{font-size:28px;}
.cart-item-info{flex:1;}
.cart-item-name{font-size:13px;font-weight:600;color:var(--text-primary);}
.cart-item-price{font-size:12px;color:var(--neon);font-family:var(--font-mono);}
.cart-remove{
  background:none;border:none;
  color:var(--text-muted);font-size:16px;cursor:pointer;
  transition:color var(--transition);
}
.cart-remove:hover{color:#ff4466;}
.cart-footer{
  padding:20px;
  border-top:1px solid var(--border);
}
.cart-total{
  display:flex;justify-content:space-between;
  font-family:var(--font-display);
  font-size:16px;font-weight:700;
  margin-bottom:16px;
}
.cart-total span:last-child{color:var(--neon);text-shadow:0 0 10px rgba(0,191,255,0.4);}
.empty-cart{text-align:center;color:var(--text-muted);padding:40px 0;font-size:14px;}
.empty-cart div{font-size:48px;margin-bottom:12px;}

/* ===== ACCESSIBILITY PANEL ===== */
.a11y-fab{
  position:fixed;
  bottom:28px;right:28px;
  z-index:300;
  display:flex;flex-direction:column;gap:10px;
  align-items:flex-end;
}
.a11y-btn{
  width:52px;height:52px;border-radius:50%;
  border:2px solid var(--neon);
  background:var(--bg-secondary);
  color:var(--neon);
  font-size:22px;cursor:pointer;
  display:flex;align-items:center;justify-content:center;
  transition:all var(--transition);
  box-shadow:0 4px 20px rgba(0,191,255,0.2);
}
.a11y-btn:hover{background:var(--neon-glow);box-shadow:0 0 20px rgba(0,191,255,0.5);}
.a11y-btn.active{background:var(--neon);color:#000;}
.a11y-panel{
  display:none;
  background:var(--bg-secondary);
  border:1px solid var(--border);
  border-radius:var(--radius-lg);
  padding:20px;
  width:280px;
  box-shadow:0 8px 40px rgba(0,0,0,0.6);
}
.a11y-panel.open{display:block;animation:fadeIn 0.2s ease;}
.a11y-panel-title{
  font-family:var(--font-display);
  font-size:13px;font-weight:700;
  color:var(--neon);margin-bottom:16px;
  letter-spacing:1px;
}
.a11y-row{
  display:flex;align-items:center;justify-content:space-between;
  margin-bottom:14px;padding-bottom:14px;
  border-bottom:1px solid var(--border);
}
.a11y-row:last-child{border-bottom:none;margin-bottom:0;}
.a11y-label{font-size:13px;color:var(--text-secondary);}
.a11y-select{
  background:var(--bg-card);
  border:1px solid var(--border);
  color:var(--text-primary);
  padding:6px 10px;border-radius:8px;
  font-size:12px;cursor:pointer;outline:none;
}
.a11y-toggle{
  width:42px;height:24px;border-radius:12px;
  background:var(--bg-card);
  border:1px solid var(--border);
  cursor:pointer;position:relative;transition:background 0.2s;
}
.a11y-toggle::after{
  content:'';position:absolute;
  top:3px;left:3px;
  width:16px;height:16px;border-radius:50%;
  background:var(--text-muted);
  transition:all 0.2s;
}
.a11y-toggle.on{background:var(--neon);}
.a11y-toggle.on::after{left:21px;background:#000;}

/* ===== VOICE INDICATOR ===== */
.voice-indicator{
  position:fixed;top:70px;right:20px;
  background:var(--bg-secondary);
  border:1px solid var(--neon);
  border-radius:var(--radius);
  padding:10px 16px;
  font-size:12px;color:var(--neon);
  font-family:var(--font-mono);
  display:none;align-items:center;gap:8px;z-index:400;
  box-shadow:0 4px 20px rgba(0,191,255,0.2);
}
.voice-indicator.show{display:flex;animation:fadeIn 0.2s ease;}
.voice-wave{display:flex;gap:3px;align-items:center;}
.wave-bar{
  width:3px;background:var(--neon);border-radius:2px;
  animation:wave 0.8s infinite;
}
.wave-bar:nth-child(1){height:8px;animation-delay:0s;}
.wave-bar:nth-child(2){height:14px;animation-delay:0.1s;}
.wave-bar:nth-child(3){height:10px;animation-delay:0.2s;}
.wave-bar:nth-child(4){height:16px;animation-delay:0.15s;}
.wave-bar:nth-child(5){height:8px;animation-delay:0.05s;}
@keyframes wave{0%,100%{transform:scaleY(0.5);}50%{transform:scaleY(1.2);}}

/* ===== TOAST ===== */
.toast{
  position:fixed;bottom:100px;right:28px;
  background:var(--bg-secondary);
  border:1px solid var(--neon);
  border-radius:var(--radius);
  padding:12px 20px;
  font-size:13px;color:var(--text-primary);
  z-index:500;
  display:none;
  align-items:center;gap:10px;
  box-shadow:0 4px 20px rgba(0,191,255,0.2);
}
.toast.show{display:flex;animation:slideUp 0.3s ease;}
@keyframes slideUp{from{transform:translateY(10px);opacity:0;}to{transform:translateY(0);opacity:1;}}
.toast-icon{font-size:18px;}

/* ===== HOVER READER ===== */
[data-speak]:hover .speak-tooltip{display:block;}
.speak-tooltip{
  display:none;position:absolute;
  background:rgba(0,191,255,0.9);color:#000;
  font-size:10px;font-weight:700;
  padding:3px 8px;border-radius:4px;
  bottom:calc(100% + 6px);left:50%;
  transform:translateX(-50%);
  white-space:nowrap;pointer-events:none;z-index:999;
}

/* ===== RESPONSIVE ===== */
@media(max-width:900px){
  .sidebar{transform:translateX(-100%);}
  .sidebar.open{transform:translateX(0);}
  .main{margin-left:0;padding:20px 16px;}
  .topbar{left:0;}
  .hamburger{display:flex;}
  .chat-layout{grid-template-columns:1fr;}
  .chat-sidebar{display:none;}
  .hero{padding:28px 20px;}
  .hero h1{font-size:24px;}
  .wizard-container{padding:24px 18px;}
}
@media(max-width:600px){
  .products-grid{grid-template-columns:1fr;}
  .stats-grid{grid-template-columns:repeat(2,1fr);}
  .cart-panel{width:100%;}
  .a11y-fab{bottom:16px;right:16px;}
}
</style>
</head>
<body>

<!-- SIDEBAR -->
<aside class="sidebar" id="sidebar" role="navigation" aria-label="Menu principal">
  <div class="sidebar-logo">
    <div class="logo-text"><span class="logo-dot"></span>CYBER<br>ROBOTICS</div>
    <div class="logo-sub">// ADVANCED TECH PLATFORM</div>
  </div>
  <ul class="nav-list" role="menubar">
    <li class="nav-item" role="none">
      <button class="nav-link active" onclick="showSection('home')" role="menuitem" aria-current="page" data-speak="Navegar para Início">
        <span class="nav-icon" aria-hidden="true">🏠</span> Início
      </button>
    </li>
    <li class="nav-item" role="none">
      <button class="nav-link" onclick="showSection('shop')" role="menuitem" data-speak="Navegar para Loja Tech">
        <span class="nav-icon" aria-hidden="true">🛒</span> Loja Tech
        <span class="nav-badge">42</span>
      </button>
    </li>
    <li class="nav-item" role="none">
      <button class="nav-link" onclick="showSection('robots')" role="menuitem" data-speak="Navegar para Robôs Domésticos">
        <span class="nav-icon" aria-hidden="true">🤖</span> Robôs Domésticos
      </button>
    </li>
    <li class="nav-item" role="none">
      <button class="nav-link" onclick="showSection('prosthetics')" role="menuitem" data-speak="Navegar para Próteses Biônicas">
        <span class="nav-icon" aria-hidden="true">🦾</span> Próteses
      </button>
    </li>
    <li class="nav-item" role="none">
      <button class="nav-link" onclick="showSection('chat')" role="menuitem" data-speak="Navegar para Assistente IA">
        <span class="nav-icon" aria-hidden="true">🧠</span> Assistente IA
      </button>
    </li>
    <li class="nav-item" role="none">
      <button class="nav-link" onclick="showSection('wizard')" role="menuitem" data-speak="Navegar para Recomendador de Robôs">
        <span class="nav-icon" aria-hidden="true">⚡</span> Recomendador
      </button>
    </li>
  </ul>
  <div class="sidebar-user" aria-label="Status do usuário">
    <div class="user-avatar" aria-hidden="true">CR</div>
    <div>
      <div class="user-name">Usuário Cyber</div>
      <div class="user-status"><span class="status-dot" aria-hidden="true"></span>Online</div>
    </div>
  </div>
</aside>

<!-- TOPBAR -->
<header class="topbar" role="banner">
  <button class="hamburger" id="hamburger" aria-label="Abrir menu" aria-expanded="false" onclick="toggleSidebar()">☰</button>
  <button class="topbar-btn" onclick="toggleCart()" aria-label="Abrir carrinho de compras" data-speak="Ver carrinho de compras">
    🛒 Carrinho <span class="cart-count" id="cartCount" aria-live="polite">0</span>
  </button>
</header>

<!-- MAIN CONTENT -->
<main class="main" id="mainContent" role="main">

  <!-- ===== HOME ===== -->
  <section class="section active" id="home" aria-labelledby="home-title">
    <div class="hero" role="region" aria-label="Destaque principal">
      <div class="hero-tag" aria-label="Sistema online">▶ SISTEMA ONLINE — v3.7.1</div>
      <h1 id="home-title">O Futuro da<br><span>Robótica Avançada</span></h1>
      <p>Plataforma integrada de tecnologia, inteligência artificial e sistemas robóticos. Do lar ao campo médico, transformamos o amanhã em realidade acessível.</p>
      <div class="hero-btns">
        <button class="btn-primary" onclick="showSection('shop')" data-speak="Explorar produtos da loja">Explorar Loja</button>
        <button class="btn-secondary" onclick="showSection('wizard')" data-speak="Iniciar recomendador de robôs">Encontrar meu Robô</button>
      </div>
    </div>
    <div class="stats-grid" role="region" aria-label="Estatísticas da plataforma">
      <div class="stat-card" data-speak="Mais de 1200 produtos disponíveis">
        <div class="stat-value">1.2K+</div>
        <div class="stat-label">PRODUTOS TECH</div>
      </div>
      <div class="stat-card" data-speak="Mais de 45 robôs domésticos">
        <div class="stat-value">45</div>
        <div class="stat-label">ROBÔS DOMÉSTICOS</div>
      </div>
      <div class="stat-card" data-speak="Mais de 280 próteses biônicas">
        <div class="stat-value">280+</div>
        <div class="stat-label">PRÓTESES BIÔNICAS</div>
      </div>
      <div class="stat-card" data-speak="Mais de 98 mil clientes satisfeitos">
        <div class="stat-value">98K</div>
        <div class="stat-label">CLIENTES ATIVOS</div>
      </div>
    </div>
    <div class="page-header">
      <h2 class="page-title">Destaques da <span>Semana</span></h2>
      <p class="page-subtitle">Produtos mais acessados pelos nossos usuários</p>
    </div>
    <div class="products-grid" role="list" aria-label="Produtos em destaque">
      <div class="product-card" role="listitem">
        <div class="product-img" role="img" aria-label="Drone de Corrida SR-9">🚁</div>
        <div class="product-body">
          <span class="product-tag">DRONE</span>
          <div class="product-name">Drone de Corrida SR-9</div>
          <div class="product-desc">Velocidade máxima 180km/h, câmera 4K, controle 5km.</div>
          <div class="product-footer">
            <div class="product-price">R$ 3.890</div>
            <button class="add-cart-btn" onclick="addToCart('Drone SR-9','🚁',3890)" aria-label="Adicionar Drone SR-9 ao carrinho">+ Carrinho</button>
          </div>
        </div>
      </div>
      <div class="product-card" role="listitem">
        <div class="product-img" role="img" aria-label="Óculos VR Pro X2">🥽</div>
        <div class="product-body">
          <span class="product-tag">VR</span>
          <div class="product-name">Óculos VR Pro X2</div>
          <div class="product-desc">Resolução 8K por olho, rastreamento ocular, Wi-Fi 6.</div>
          <div class="product-footer">
            <div class="product-price">R$ 8.490</div>
            <button class="add-cart-btn" onclick="addToCart('Óculos VR Pro X2','🥽',8490)" aria-label="Adicionar Óculos VR Pro X2 ao carrinho">+ Carrinho</button>
          </div>
        </div>
      </div>
      <div class="product-card" role="listitem">
        <div class="product-img" role="img" aria-label="Kit Sensor Neural">🧬</div>
        <div class="product-body">
          <span class="product-tag">SENSOR</span>
          <div class="product-name">Kit Sensor Neural</div>
          <div class="product-desc">Interface cérebro-máquina para projetos avançados.</div>
          <div class="product-footer">
            <div class="product-price">R$ 14.700</div>
            <button class="add-cart-btn" onclick="addToCart('Kit Sensor Neural','🧬',14700)" aria-label="Adicionar Kit Sensor Neural ao carrinho">+ Carrinho</button>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ===== SHOP ===== -->
  <section class="section" id="shop" aria-labelledby="shop-title">
    <div class="page-header">
      <h2 class="page-title" id="shop-title">Loja <span>Tech</span></h2>
      <p class="page-subtitle">Equipamentos, componentes e dispositivos de ponta</p>
    </div>
    <div class="filter-bar" role="search" aria-label="Filtros e busca de produtos">
      <input type="search" class="search-input" id="searchInput" placeholder="🔍  Buscar produto..." aria-label="Buscar produto" oninput="filterProducts()"/>
      <button class="filter-btn active" onclick="setFilter('todos',this)" data-speak="Ver todos os produtos">Todos</button>
      <button class="filter-btn" onclick="setFilter('drone',this)" data-speak="Filtrar drones">Drones</button>
      <button class="filter-btn" onclick="setFilter('vr',this)" data-speak="Filtrar realidade virtual">VR</button>
      <button class="filter-btn" onclick="setFilter('sensor',this)" data-speak="Filtrar sensores">Sensores</button>
      <button class="filter-btn" onclick="setFilter('componente',this)" data-speak="Filtrar componentes">Componentes</button>
    </div>
    <div class="products-grid" id="productsGrid" role="list" aria-label="Lista de produtos">
    </div>
  </section>

  <!-- ===== ROBOTS ===== -->
  <section class="section" id="robots" aria-labelledby="robots-title">
    <div class="page-header">
      <h2 class="page-title" id="robots-title">Robôs <span>Domésticos</span></h2>
      <p class="page-subtitle">Assistência inteligente para cada ambiente</p>
    </div>
    <div class="robots-grid tab-content active" id="tab-robots" role="list" aria-label="Robôs domésticos disponíveis">
      <div class="robot-card" role="listitem">
        <span class="robot-emoji" role="img" aria-label="Robô assistente doméstico">🤖</span>
        <div class="robot-name">ARIA Home Pro</div>
        <div class="robot-category">// ASSISTENTE DOMÉSTICO</div>
        <ul class="robot-specs" aria-label="Especificações técnicas">
          <li>IA conversacional GPT-5 embutida</li>
          <li>Reconhecimento facial de 50 pessoas</li>
          <li>Mobilidade autônoma 360°</li>
          <li>Bateria 18h contínuas</li>
          <li>Conectividade Wi-Fi 6E + 5G</li>
        </ul>
        <div class="robot-price" aria-label="Preço R$ 28.900">R$ 28.900</div>
        <div class="robot-btns">
          <button class="btn-outline" onclick="addToCart('ARIA Home Pro','🤖',28900)" aria-label="Comprar ARIA Home Pro">Comprar</button>
          <button class="btn-outline" onclick="showToast('✅ Orçamento solicitado! Entraremos em contato em 24h.')" aria-label="Solicitar orçamento personalizado para ARIA Home Pro">Orçamento</button>
        </div>
      </div>
      <div class="robot-card" role="listitem">
        <span class="robot-emoji" role="img" aria-label="Robô de limpeza inteligente">🧹</span>
        <div class="robot-name">CleanBot Ultra X</div>
        <div class="robot-category">// LIMPEZA INTELIGENTE</div>
        <ul class="robot-specs" aria-label="Especificações técnicas">
          <li>Mapeamento 3D LiDAR preciso</li>
          <li>Aspiração 8000Pa ultra-potente</li>
          <li>Lavagem simultânea a vapor</li>
          <li>Autocarga e esvaziamento automático</li>
          <li>App controle remoto iOS/Android</li>
        </ul>
        <div class="robot-price" aria-label="Preço R$ 7.490">R$ 7.490</div>
        <div class="robot-btns">
          <button class="btn-outline" onclick="addToCart('CleanBot Ultra X','🧹',7490)" aria-label="Comprar CleanBot Ultra X">Comprar</button>
          <button class="btn-outline" onclick="showToast('✅ Orçamento solicitado!')" aria-label="Solicitar orçamento CleanBot">Orçamento</button>
        </div>
      </div>
      <div class="robot-card" role="listitem">
        <span class="robot-emoji" role="img" aria-label="Robô de segurança patrimonial">🛡️</span>
        <div class="robot-name">GuardBot Sentinel</div>
        <div class="robot-category">// SEGURANÇA PATRIMONIAL</div>
        <ul class="robot-specs" aria-label="Especificações técnicas">
          <li>Visão noturna 4K infravermelha</li>
          <li>Detecção de intrusos por IA</li>
          <li>Alarme sonoro 120dB integrado</li>
          <li>Transmissão ao vivo 24/7</li>
          <li>Patrulha autônoma programável</li>
        </ul>
        <div class="robot-price" aria-label="Preço R$ 18.600">R$ 18.600</div>
        <div class="robot-btns">
          <button class="btn-outline" onclick="addToCart('GuardBot Sentinel','🛡️',18600)" aria-label="Comprar GuardBot Sentinel">Comprar</button>
          <button class="btn-outline" onclick="showToast('✅ Orçamento solicitado!')" aria-label="Solicitar orçamento GuardBot">Orçamento</button>
        </div>
      </div>
    </div>
  </section>

  <!-- ===== PROSTHETICS ===== -->
  <section class="section" id="prosthetics" aria-labelledby="prosthetics-title">
    <div class="page-header">
      <h2 class="page-title" id="prosthetics-title">Próteses <span>Biônicas</span></h2>
      <p class="page-subtitle">Tecnologia de ponta para reabilitar e transformar vidas</p>
    </div>
    <div class="tabs" role="tablist" aria-label="Categorias de próteses">
      <button class="tab-btn active" onclick="switchTab('humans')" role="tab" aria-selected="true" aria-controls="tab-humans" id="tab-humans-btn" data-speak="Ver próteses para humanos">🧑 Humanos</button>
      <button class="tab-btn" onclick="switchTab('pets')" role="tab" aria-selected="false" aria-controls="tab-pets" id="tab-pets-btn" data-speak="Ver próteses para animais de estimação">🐾 Animais (Pet-Biometrics)</button>
    </div>
    <div class="tab-content active robots-grid" id="tab-humans" role="tabpanel" aria-labelledby="tab-humans-btn">
      <div class="robot-card" role="listitem">
        <span class="robot-emoji" role="img" aria-label="Prótese de braço biônico">🦾</span>
        <div class="robot-name">BioArm Nexus 7</div>
        <div class="robot-category">// MEMBRO SUPERIOR BIÔNICO</div>
        <ul class="robot-specs" aria-label="Especificações técnicas">
          <li>Controle por sinais mioelétricos</li>
          <li>Feedback tátil em tempo real</li>
          <li>36 graus de liberdade de movimento</li>
          <li>Material titânio + fibra carbono</li>
          <li>Carga por indução wireless</li>
        </ul>
        <div class="robot-price" aria-label="A partir de R$ 42.000">A partir de R$ 42.000</div>
        <div class="robot-btns">
          <button class="btn-outline" onclick="showToast('✅ Orçamento personalizado enviado ao seu e-mail!')" aria-label="Solicitar orçamento personalizado para BioArm Nexus 7">Orçamento Personalizado</button>
        </div>
      </div>
      <div class="robot-card" role="listitem">
        <span class="robot-emoji" role="img" aria-label="Prótese de perna biônica">🦿</span>
        <div class="robot-name">NeoLeg Strider Pro</div>
        <div class="robot-category">// MEMBRO INFERIOR BIÔNICO</div>
        <ul class="robot-specs" aria-label="Especificações técnicas">
          <li>Adaptação automática ao terreno</li>
          <li>Amortecimento ativo inteligente</li>
          <li>Suporta até 180kg de carga</li>
          <li>Regeneração de energia cinética</li>
          <li>Integração com exoesqueleto</li>
        </ul>
        <div class="robot-price" aria-label="A partir de R$ 56.000">A partir de R$ 56.000</div>
        <div class="robot-btns">
          <button class="btn-outline" onclick="showToast('✅ Orçamento personalizado enviado!')" aria-label="Solicitar orçamento personalizado para NeoLeg Strider Pro">Orçamento Personalizado</button>
        </div>
      </div>
      <div class="robot-card" role="listitem">
        <span class="robot-emoji" role="img" aria-label="Implante ocular biônico">👁️</span>
        <div class="robot-name">RetinalX Visão 4K</div>
        <div class="robot-category">// IMPLANTE OCULAR</div>
        <ul class="robot-specs" aria-label="Especificações técnicas">
          <li>Resolução 4K por retina artificial</li>
          <li>Visão noturna e zoom 20x</li>
          <li>Detecção de faces e textos</li>
          <li>Compatível com AR overlay</li>
          <li>Biocompatível 100%, ISO 13485</li>
        </ul>
        <div class="robot-price" aria-label="A partir de R$ 89.000">A partir de R$ 89.000</div>
        <div class="robot-btns">
          <button class="btn-outline" onclick="showToast('✅ Consulta agendada com especialista!')" aria-label="Solicitar consulta para RetinalX">Agendar Consulta</button>
        </div>
      </div>
    </div>
    <div class="tab-content robots-grid" id="tab-pets" role="tabpanel" aria-labelledby="tab-pets-btn">
      <div class="robot-card" role="listitem">
        <span class="robot-emoji" role="img" aria-label="Prótese de pata para cão">🐕</span>
        <div class="robot-name">PawTech Canine Pro</div>
        <div class="robot-category">// PATA BIÔNICA — CANINO</div>
        <ul class="robot-specs" aria-label="Especificações técnicas">
          <li>Adaptação automática ao porte</li>
          <li>Material antialérgico grau médico</li>
          <li>Impermeável IP68</li>
          <li>Sensor de pressão integrado</li>
          <li>Compatível com raças até 60kg</li>
        </ul>
        <div class="robot-price" aria-label="A partir de R$ 8.900">A partir de R$ 8.900</div>
        <div class="robot-btns">
          <button class="btn-outline" onclick="showToast('✅ Orçamento vet-personalizado enviado!')" aria-label="Solicitar orçamento para PawTech Canine">Orçamento Vet</button>
        </div>
      </div>
      <div class="robot-card" role="listitem">
        <span class="robot-emoji" role="img" aria-label="Prótese de pata para gato">🐈</span>
        <div class="robot-name">FelineX Nano</div>
        <div class="robot-category">// PATA BIÔNICA — FELINO</div>
        <ul class="robot-specs" aria-label="Especificações técnicas">
          <li>Ultra-leve, 18 gramas</li>
          <li>Amortecimento de salto ativo</li>
          <li>Grip adaptativo em superfícies</li>
          <li>Auto-ajuste de tamanho gradual</li>
          <li>Compatível com felinos até 8kg</li>
        </ul>
        <div class="robot-price" aria-label="A partir de R$ 5.400">A partir de R$ 5.400</div>
        <div class="robot-btns">
          <button class="btn-outline" onclick="showToast('✅ Orçamento vet-personalizado enviado!')" aria-label="Solicitar orçamento para FelineX Nano">Orçamento Vet</button>
        </div>
      </div>
    </div>
  </section>

  <!-- ===== WIZARD ===== -->
  <section class="section" id="wizard" aria-labelledby="wizard-title">
    <div class="page-header">
      <h2 class="page-title" id="wizard-title">Recomendador de <span>Robôs</span></h2>
      <p class="page-subtitle">Responda algumas perguntas e encontre o robô ideal para você</p>
    </div>
    <div class="wizard-container" role="region" aria-label="Assistente de recomendação">
      <div class="wizard-progress" role="group" aria-label="Progresso do questionário">
        <div class="progress-step current" id="ps1"><div class="step-circle">1</div><div class="step-label">Ambiente</div></div>
        <div class="progress-step" id="ps2"><div class="step-circle">2</div><div class="step-label">Tarefa</div></div>
        <div class="progress-step" id="ps3"><div class="step-circle">3</div><div class="step-label">Orçamento</div></div>
        <div class="progress-step" id="ps4"><div class="step-circle">4</div><div class="step-label">Resultado</div></div>
      </div>

      <!-- Step 1 -->
      <div class="wizard-step active" id="wstep1">
        <div class="wizard-question">Qual o tamanho do seu ambiente?</div>
        <div class="wizard-hint">Selecione a opção que melhor descreve o local onde o robô vai operar.</div>
        <div class="wizard-options" role="group" aria-label="Opções de tamanho do ambiente">
          <div class="wizard-option" onclick="selectOption(this,'size','pequeno')" tabindex="0" role="button" aria-pressed="false" data-speak="Ambiente pequeno, até 50 metros quadrados">
            <div class="wizard-option-icon">🏠</div>
            <div class="wizard-option-label">Pequeno</div>
            <div class="wizard-option-sub">Até 50m²</div>
          </div>
          <div class="wizard-option" onclick="selectOption(this,'size','medio')" tabindex="0" role="button" aria-pressed="false" data-speak="Ambiente médio, de 50 a 150 metros quadrados">
            <div class="wizard-option-icon">🏡</div>
            <div class="wizard-option-label">Médio</div>
            <div class="wizard-option-sub">50 – 150m²</div>
          </div>
          <div class="wizard-option" onclick="selectOption(this,'size','grande')" tabindex="0" role="button" aria-pressed="false" data-speak="Ambiente grande, acima de 150 metros quadrados">
            <div class="wizard-option-icon">🏢</div>
            <div class="wizard-option-label">Grande</div>
            <div class="wizard-option-sub">+150m²</div>
          </div>
        </div>
        <div class="wizard-nav">
          <span></span>
          <button class="btn-primary" onclick="nextStep(1)" aria-label="Ir para próxima pergunta">Próximo →</button>
        </div>
      </div>

      <!-- Step 2 -->
      <div class="wizard-step" id="wstep2">
        <div class="wizard-question">Qual a principal tarefa?</div>
        <div class="wizard-hint">O robô será focado principalmente em:</div>
        <div class="wizard-options" role="group" aria-label="Opções de tarefa principal">
          <div class="wizard-option" onclick="selectOption(this,'task','limpeza')" tabindex="0" role="button" aria-pressed="false" data-speak="Tarefa de limpeza e organização">
            <div class="wizard-option-icon">🧹</div>
            <div class="wizard-option-label">Limpeza</div>
            <div class="wizard-option-sub">Aspirar e lavar</div>
          </div>
          <div class="wizard-option" onclick="selectOption(this,'task','assistencia')" tabindex="0" role="button" aria-pressed="false" data-speak="Tarefa de assistência e companhia">
            <div class="wizard-option-icon">🤝</div>
            <div class="wizard-option-label">Assistência</div>
            <div class="wizard-option-sub">Companhia e ajuda</div>
          </div>
          <div class="wizard-option" onclick="selectOption(this,'task','seguranca')" tabindex="0" role="button" aria-pressed="false" data-speak="Tarefa de segurança e vigilância">
            <div class="wizard-option-icon">🛡️</div>
            <div class="wizard-option-label">Segurança</div>
            <div class="wizard-option-sub">Vigilância 24h</div>
          </div>
          <div class="wizard-option" onclick="selectOption(this,'task','educacao')" tabindex="0" role="button" aria-pressed="false" data-speak="Tarefa de educação e entretenimento">
            <div class="wizard-option-icon">📚</div>
            <div class="wizard-option-label">Educação</div>
            <div class="wizard-option-sub">Ensino e lazer</div>
          </div>
        </div>
        <div class="wizard-nav">
          <button class="btn-secondary" onclick="prevStep(2)" aria-label="Voltar para pergunta anterior">← Voltar</button>
          <button class="btn-primary" onclick="nextStep(2)" aria-label="Ir para próxima pergunta">Próximo →</button>
        </div>
      </div>

      <!-- Step 3 -->
      <div class="wizard-step" id="wstep3">
        <div class="wizard-question">Qual seu orçamento estimado?</div>
        <div class="wizard-hint">Escolha a faixa de investimento que melhor se adequa ao seu planejamento.</div>
        <div class="wizard-options" role="group" aria-label="Opções de orçamento">
          <div class="wizard-option" onclick="selectOption(this,'budget','baixo')" tabindex="0" role="button" aria-pressed="false" data-speak="Orçamento até 10 mil reais">
            <div class="wizard-option-icon">💚</div>
            <div class="wizard-option-label">Econômico</div>
            <div class="wizard-option-sub">Até R$ 10K</div>
          </div>
          <div class="wizard-option" onclick="selectOption(this,'budget','medio')" tabindex="0" role="button" aria-pressed="false" data-speak="Orçamento de 10 a 30 mil reais">
            <div class="wizard-option-icon">💙</div>
            <div class="wizard-option-label">Intermediário</div>
            <div class="wizard-option-sub">R$ 10K – R$ 30K</div>
          </div>
          <div class="wizard-option" onclick="selectOption(this,'budget','alto')" tabindex="0" role="button" aria-pressed="false" data-speak="Orçamento acima de 30 mil reais">
            <div class="wizard-option-icon">💜</div>
            <div class="wizard-option-label">Premium</div>
            <div class="wizard-option-sub">+R$ 30K</div>
          </div>
        </div>
        <div class="wizard-nav">
          <button class="btn-secondary" onclick="prevStep(3)" aria-label="Voltar para pergunta anterior">← Voltar</button>
          <button class="btn-primary" onclick="showResult()" aria-label="Ver resultado da recomendação">Ver Resultado →</button>
        </div>
      </div>

      <!-- Step 4 — Result -->
      <div class="wizard-step" id="wstep4">
        <div class="wizard-result" role="region" aria-live="polite" aria-label="Resultado da recomendação">
          <div class="wizard-result-emoji" id="resultEmoji" role="img" aria-label="Robô recomendado">🤖</div>
          <h2 id="resultName">Robô Recomendado</h2>
          <p id="resultDesc">Descrição do robô.</p>
          <div class="wizard-result-price" id="resultPrice" aria-label="Preço do robô recomendado">—</div>
          <div style="display:flex;gap:12px;justify-content:center;flex-wrap:wrap;margin-top:8px;">
            <button class="btn-primary" onclick="addToCartResult()" aria-label="Adicionar robô recomendado ao carrinho">Adicionar ao Carrinho</button>
            <button class="btn-secondary" onclick="resetWizard()" aria-label="Reiniciar questionário de recomendação">Recomeçar</button>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ===== CHAT ===== -->
  <section class="section" id="chat" aria-labelledby="chat-title">
    <h2 class="page-title" id="chat-title" style="margin-bottom:16px;">Assistente <span style="color:var(--neon)">IA</span></h2>
    <div class="chat-layout" role="region" aria-label="Interface de chat com assistente IA">
      <aside class="chat-sidebar" aria-label="Histórico de conversas">
        <div class="chat-sidebar-header">// CONVERSAS RECENTES</div>
        <div class="chat-history" role="list">
          <div class="chat-history-item active" role="listitem" tabindex="0">
            <div class="history-title">Qual robô é ideal?</div>
            <div class="history-time">Hoje, 14:32</div>
          </div>
          <div class="chat-history-item" role="listitem" tabindex="0">
            <div class="history-title">Prótese braço direito</div>
            <div class="history-time">Ontem, 09:14</div>
          </div>
          <div class="chat-history-item" role="listitem" tabindex="0">
            <div class="history-title">Comparar drones</div>
            <div class="history-time">18/05, 18:50</div>
          </div>
          <div class="chat-history-item" role="listitem" tabindex="0">
            <div class="history-title">Pet prótese gato</div>
            <div class="history-time">16/05, 11:20</div>
          </div>
        </div>
        <button class="new-chat-btn" onclick="newChat()" aria-label="Iniciar nova conversa">+ Nova Conversa</button>
      </aside>
      <div class="chat-main">
        <div class="chat-header">
          <div class="chat-ai-avatar" role="img" aria-label="Avatar do assistente IA">🧠</div>
          <div>
            <div class="chat-ai-name">CYBER AI v3.7</div>
            <div class="chat-ai-status"><span class="status-dot" aria-hidden="true"></span><span class="status-online">ONLINE</span> — Pronto para ajudar</div>
          </div>
        </div>
        <div class="messages-area" id="messagesArea" role="log" aria-label="Mensagens do chat" aria-live="polite">
          <div class="msg ai">
            <div class="msg-avatar" role="img" aria-label="Avatar da IA">🧠</div>
            <div class="msg-bubble msg-intro">
              Olá! Sou o <strong>Cyber AI</strong>, seu assistente especializado em robótica e tecnologia avançada. 🤖<br><br>
              Posso te ajudar a <em>encontrar produtos</em>, comparar especificações, tirar dúvidas sobre próteses biônicas, ou recomendar o robô perfeito para o seu caso.<br><br>
              Como posso ajudar hoje?
            </div>
          </div>
          <div class="typing-indicator" id="typingIndicator" aria-label="IA está digitando">
            <div class="msg-avatar" aria-hidden="true">🧠</div>
            <div class="typing-dot"></div>
            <div class="typing-dot"></div>
            <div class="typing-dot"></div>
          </div>
        </div>
        <div class="chat-input-area">
          <label for="chatInput" class="sr-only">Digite sua mensagem</label>
          <input type="text" class="chat-input" id="chatInput" placeholder="Pergunte sobre robótica, próteses, produtos..." aria-label="Digite sua mensagem" onkeydown="if(event.key==='Enter')sendMessage()"/>
          <button class="send-btn" onclick="sendMessage()" aria-label="Enviar mensagem">➤</button>
        </div>
      </div>
    </div>
  </section>

</main>
<!-- END MAIN -->

<!-- CART -->
<div class="cart-overlay" id="cartOverlay" role="dialog" aria-modal="true" aria-label="Carrinho de compras" onclick="closeCart(event)">
  <div class="cart-panel">
    <div class="cart-header">
      <div class="cart-title">🛒 Carrinho</div>
      <button class="cart-close" onclick="toggleCart()" aria-label="Fechar carrinho">✕</button>
    </div>
    <div class="cart-items" id="cartItems" role="list" aria-label="Itens no carrinho">
      <div class="empty-cart" id="emptyCart">
        <div aria-hidden="true">🛒</div>
        Seu carrinho está vazio
      </div>
    </div>
    <div class="cart-footer">
      <div class="cart-total">
        <span>Total:</span>
        <span id="cartTotal" aria-live="polite">R$ 0</span>
      </div>
      <button class="btn-primary" style="width:100%;" onclick="showToast('✅ Pedido finalizado com sucesso!')" aria-label="Finalizar compra">Finalizar Compra</button>
    </div>
  </div>
</div>

<!-- ACCESSIBILITY FAB -->
<div class="a11y-fab" role="complementary" aria-label="Ferramentas de acessibilidade">
  <div class="a11y-panel" id="a11yPanel" aria-label="Painel de acessibilidade">
    <div class="a11y-panel-title">// ACESSIBILIDADE</div>
    <div class="a11y-row">
      <span class="a11y-label">🔊 Leitor de Tela</span>
      <button class="a11y-toggle" id="ttsToggle" onclick="toggleTTS()" role="switch" aria-checked="false" aria-label="Ativar leitor de tela"></button>
    </div>
    <div class="a11y-row">
      <span class="a11y-label">🌐 Idioma da Voz</span>
      <select class="a11y-select" id="langSelect" onchange="changeLang()" aria-label="Selecionar idioma da leitura em voz">
        <option value="pt-BR">🇧🇷 Português</option>
        <option value="en-US">🇺🇸 English</option>
        <option value="es-ES">🇪🇸 Español</option>
        <option value="fr-FR">🇫🇷 Français</option>
        <option value="de-DE">🇩🇪 Deutsch</option>
        <option value="ja-JP">🇯🇵 日本語</option>
        <option value="zh-CN">🇨🇳 中文</option>
        <option value="it-IT">🇮🇹 Italiano</option>
        <option value="ru-RU">🇷🇺 Русский</option>
        <option value="ar-SA">🇸🇦 العربية</option>
      </select>
    </div>
    <div class="a11y-row">
      <span class="a11y-label">🖐 Ler ao Passar</span>
      <button class="a11y-toggle on" id="hoverToggle" onclick="toggleHoverRead()" role="switch" aria-checked="true" aria-label="Ativar leitura ao passar o mouse"></button>
    </div>
    <div class="a11y-row">
      <span class="a11y-label">📖 Ler Tela Toda</span>
      <button class="btn-secondary" onclick="readCurrentPage()" style="padding:6px 14px;font-size:12px;" aria-label="Ler todo o conteúdo da tela atual">▶ Ler</button>
    </div>
  </div>
  <button class="a11y-btn" id="a11yMainBtn" onclick="toggleA11yPanel()" aria-expanded="false" aria-controls="a11yPanel" aria-label="Abrir ferramentas de acessibilidade" title="Acessibilidade">🖐</button>
</div>

<!-- VOICE INDICATOR -->
<div class="voice-indicator" id="voiceIndicator" role="status" aria-live="polite" aria-label="Leitura em voz ativa">
  <div class="voice-wave" aria-hidden="true">
    <div class="wave-bar"></div><div class="wave-bar"></div>
    <div class="wave-bar"></div><div class="wave-bar"></div>
    <div class="wave-bar"></div>
  </div>
  <span id="voiceText">Lendo...</span>
</div>

<!-- TOAST -->
<div class="toast" id="toast" role="alert" aria-live="assertive">
  <span class="toast-icon" aria-hidden="true" id="toastIcon">✅</span>
  <span id="toastMsg">Mensagem</span>
</div>

<!-- SR ONLY style -->
<style>.sr-only{position:absolute;width:1px;height:1px;padding:0;margin:-1px;overflow:hidden;clip:rect(0,0,0,0);white-space:nowrap;border:0;}</style>

<script>
// ===== PRODUCTS DATA =====
const PRODUCTS = [
  {id:1,name:'Drone SR-9 Racing',emoji:'🚁',tag:'drone',desc:'Velocidade 180km/h, câmera 4K FPV.',price:3890},
  {id:2,name:'Drone Agro MX-2',emoji:'🚜',tag:'drone',desc:'Pulverização agrícola inteligente, 10ha/h.',price:12400},
  {id:3,name:'Óculos VR Pro X2',emoji:'🥽',tag:'vr',desc:'Resolução 8K, rastreamento ocular 120fps.',price:8490},
  {id:4,name:'Headset VR Ultra',emoji:'🎮',tag:'vr',desc:'Áudio espacial, 110° FOV, 6DoF wireless.',price:5200},
  {id:5,name:'Kit Sensor Neural',emoji:'🧬',tag:'sensor',desc:'Interface cérebro-máquina para makers.',price:14700},
  {id:6,name:'Sensor LiDAR 360',emoji:'📡',tag:'sensor',desc:'Varredura 3D 100m, 300k pontos/s.',price:6800},
  {id:7,name:'Placa IA Edge X3',emoji:'💻',tag:'componente',desc:'NPU 12 TOPS, inferência local de IA.',price:2200},
  {id:8,name:'Motor Servo HD Pro',emoji:'⚙️',tag:'componente',desc:'Torque 40kg/cm, encoder magnético.',price:890},
  {id:9,name:'Bateria Solid-State 10Ah',emoji:'🔋',tag:'componente',desc:'Densidade 500Wh/kg, ciclos ilimitados.',price:3100},
  {id:10,name:'Câmera 3D Infrared',emoji:'📷',tag:'sensor',desc:'Detecção profundidade 10m, IP66.',price:4300},
  {id:11,name:'Drone Fotografia 8K',emoji:'🎥',tag:'drone',desc:'Gimbal 3 eixos, autonomia 55min.',price:9800},
  {id:12,name:'Óculos AR Glass 2',emoji:'👓',tag:'vr',desc:'Realidade aumentada, HUD integrado.',price:11200},
];

let cart = [];
let cartOpen = false;
let currentFilter = 'todos';
let ttsEnabled = false;
let hoverReadEnabled = true;
let currentLang = 'pt-BR';
let wizardAnswers = {};
let wizardStep = 1;
let resultRobot = null;

// ===== NAVIGATION =====
function showSection(id) {
  document.querySelectorAll('.section').forEach(s => s.classList.remove('active'));
  document.querySelectorAll('.nav-link').forEach(l => l.classList.remove('active'));
  const sec = document.getElementById(id);
  if(sec) {
    sec.classList.add('active');
    sec.setAttribute('aria-label', sec.getAttribute('aria-labelledby') ? 
      document.getElementById(sec.getAttribute('aria-labelledby'))?.textContent : id);
  }
  document.querySelectorAll('.nav-link').forEach(l => {
    if(l.getAttribute('onclick')?.includes(`'${id}'`)) {
      l.classList.add('active');
      l.setAttribute('aria-current','page');
    } else {
      l.removeAttribute('aria-current');
    }
  });
  if(window.innerWidth <= 900) closeSidebar();
  if(id === 'shop') renderProducts();
  window.scrollTo({top:0,behavior:'smooth'});
  if(ttsEnabled) speakText(id === 'home' ? 'Seção Início' : id === 'shop' ? 'Loja Tech' : id === 'robots' ? 'Robôs Domésticos' : id === 'prosthetics' ? 'Próteses Biônicas' : id === 'wizard' ? 'Recomendador de Robôs' : 'Assistente IA');
}

// ===== SIDEBAR TOGGLE =====
function toggleSidebar() {
  const sb = document.getElementById('sidebar');
  const hb = document.getElementById('hamburger');
  const isOpen = sb.classList.toggle('open');
  hb.setAttribute('aria-expanded', isOpen);
}
function closeSidebar() {
  document.getElementById('sidebar').classList.remove('open');
  document.getElementById('hamburger').setAttribute('aria-expanded','false');
}

// ===== PRODUCTS =====
function renderProducts() {
  const grid = document.getElementById('productsGrid');
  const search = document.getElementById('searchInput').value.toLowerCase();
  const filtered = PRODUCTS.filter(p => {
    const matchFilter = currentFilter === 'todos' || p.tag === currentFilter;
    const matchSearch = !search || p.name.toLowerCase().includes(search) || p.desc.toLowerCase().includes(search);
    return matchFilter && matchSearch;
  });
  if(!filtered.length) {
    grid.innerHTML = '<p style="color:var(--text-muted);grid-column:1/-1;text-align:center;padding:40px;">Nenhum produto encontrado.</p>';
    return;
  }
  grid.innerHTML = filtered.map(p => `
    <div class="product-card" role="listitem">
      <div class="product-img" role="img" aria-label="${p.name}">${p.emoji}</div>
      <div class="product-body">
        <span class="product-tag">${p.tag.toUpperCase()}</span>
        <div class="product-name">${p.name}</div>
        <div class="product-desc">${p.desc}</div>
        <div class="product-footer">
          <div class="product-price" aria-label="Preço R$ ${p.price.toLocaleString('pt-BR')}">R$ ${p.price.toLocaleString('pt-BR')}</div>
          <button class="add-cart-btn" onclick="addToCart('${p.name}','${p.emoji}',${p.price})" aria-label="Adicionar ${p.name} ao carrinho">+ Carrinho</button>
        </div>
      </div>
    </div>`).join('');
}

function setFilter(f, btn) {
  currentFilter = f;
  document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
  btn.classList.add('active');
  renderProducts();
}
function filterProducts() { renderProducts(); }

// ===== CART =====
function addToCart(name, emoji, price) {
  cart.push({name, emoji, price});
  updateCart();
  showToast(`✅ ${name} adicionado ao carrinho!`);
  if(ttsEnabled) speakText(name + ' adicionado ao carrinho');
}
function updateCart() {
  const count = cart.length;
  document.getElementById('cartCount').textContent = count;
  const total = cart.reduce((s,i) => s + i.price, 0);
  document.getElementById('cartTotal').textContent = 'R$ ' + total.toLocaleString('pt-BR');
  const empty = document.getElementById('emptyCart');
  const items = document.getElementById('cartItems');
  if(!count) {
    empty.style.display = 'block';
    const existing = items.querySelectorAll('.cart-item');
    existing.forEach(e => e.remove());
    return;
  }
  empty.style.display = 'none';
  items.innerHTML = cart.map((item, i) => `
    <div class="cart-item" role="listitem">
      <div class="cart-item-emoji" aria-hidden="true">${item.emoji}</div>
      <div class="cart-item-info">
        <div class="cart-item-name">${item.name}</div>
        <div class="cart-item-price">R$ ${item.price.toLocaleString('pt-BR')}</div>
      </div>
      <button class="cart-remove" onclick="removeCartItem(${i})" aria-label="Remover ${item.name} do carrinho">✕</button>
    </div>`).join('') + `<div class="empty-cart" id="emptyCart" style="display:none"><div>🛒</div>Seu carrinho está vazio</div>`;
}
function removeCartItem(i) {
  cart.splice(i, 1);
  updateCart();
}
function toggleCart() {
  cartOpen = !cartOpen;
  document.getElementById('cartOverlay').classList.toggle('open', cartOpen);
  if(cartOpen && ttsEnabled) speakText('Carrinho de compras aberto');
}
function closeCart(e) {
  if(e.target === document.getElementById('cartOverlay')) toggleCart();
}

// ===== TABS =====
function switchTab(id) {
  document.querySelectorAll('.tab-content').forEach(t => {
    t.classList.remove('active');
    t.setAttribute('aria-hidden','true');
  });
  document.querySelectorAll('.tab-btn').forEach(b => {
    b.classList.remove('active');
    b.setAttribute('aria-selected','false');
  });
  const content = document.getElementById('tab-' + id);
  const btn = document.getElementById('tab-' + id + '-btn');
  if(content) { content.classList.add('active'); content.removeAttribute('aria-hidden'); }
  if(btn) { btn.classList.add('active'); btn.setAttribute('aria-selected','true'); }
  if(ttsEnabled) speakText(id === 'humans' ? 'Próteses para humanos' : 'Próteses para animais');
}

// ===== WIZARD =====
function selectOption(el, key, value) {
  const parent = el.parentElement;
  parent.querySelectorAll('.wizard-option').forEach(o => {
    o.classList.remove('selected');
    o.setAttribute('aria-pressed','false');
  });
  el.classList.add('selected');
  el.setAttribute('aria-pressed','true');
  wizardAnswers[key] = value;
  if(ttsEnabled) speakText(el.querySelector('.wizard-option-label').textContent + ' selecionado');
}
function nextStep(from) {
  if(from === 1 && !wizardAnswers.size) { showToast('⚠️ Selecione uma opção antes de continuar.'); return; }
  if(from === 2 && !wizardAnswers.task) { showToast('⚠️ Selecione uma tarefa antes de continuar.'); return; }
  goToStep(from + 1);
}
function prevStep(from) { goToStep(from - 1); }
function goToStep(n) {
  wizardStep = n;
  document.querySelectorAll('.wizard-step').forEach(s => s.classList.remove('active'));
  const step = document.getElementById('wstep' + n);
  if(step) { step.classList.add('active'); step.focus(); }
  document.querySelectorAll('.progress-step').forEach((s, i) => {
    s.classList.remove('current','done');
    if(i + 1 < n) s.classList.add('done');
    else if(i + 1 === n) s.classList.add('current');
  });
}
function showResult() {
  if(!wizardAnswers.budget) { showToast('⚠️ Selecione um orçamento antes de continuar.'); return; }
  const robots = {
    limpeza: { small:{n:'CleanBot Mini',e:'🧹',p:'R$ 3.490',d:'Compacto e eficiente para ambientes pequenos.'},
                medio:{n:'CleanBot Ultra X',e:'🧹',p:'R$ 7.490',d:'Mapeamento LiDAR e aspiração poderosa.'},
                large:{n:'CleanBot Industrial Pro',e:'🏭',p:'R$ 22.000',d:'Solução empresarial com múltiplos módulos.'} },
    assistencia:{ small:{n:'ARIA Mini',e:'🤖',p:'R$ 12.900',d:'Assistente compacto com IA conversacional.'},
                  medio:{n:'ARIA Home Pro',e:'🤖',p:'R$ 28.900',d:'IA completa, reconhecimento facial e mobilidade 360°.'},
                  large:{n:'ARIA Enterprise',e:'🏢',p:'R$ 58.000',d:'Versão corporativa com múltiplas câmeras.'} },
    seguranca:{ small:{n:'GuardBot Lite',e:'🛡️',p:'R$ 8.900',d:'Vigilância básica com câmera HD e alarme.'},
                medio:{n:'GuardBot Sentinel',e:'🛡️',p:'R$ 18.600',d:'Patrulha autônoma e visão noturna 4K.'},
                large:{n:'GuardBot Pro Shield',e:'🔐',p:'R$ 45.000',d:'Sistema completo de segurança perimetral.'} },
    educacao:{ small:{n:'LearnBot Jr.',e:'📚',p:'R$ 2.900',d:'Robô educativo para crianças de 5 a 12 anos.'},
               medio:{n:'EduBot Pro',e:'🎓',p:'R$ 9.800',d:'Plataforma de ensino STEAM com IA.'},
               large:{n:'EduBot Campus',e:'🏫',p:'R$ 35.000',d:'Solução completa para escolas e universidades.'} }
  };
  const task = wizardAnswers.task || 'limpeza';
  const budget = wizardAnswers.budget;
  const sizeKey = budget === 'baixo' ? 'small' : budget === 'medio' ? 'medio' : 'large';
  const robot = (robots[task] || robots.limpeza)[sizeKey];
  resultRobot = robot;
  document.getElementById('resultEmoji').textContent = robot.e;
  document.getElementById('resultEmoji').setAttribute('aria-label', robot.n);
  document.getElementById('resultName').textContent = robot.n;
  document.getElementById('resultDesc').textContent = robot.d;
  document.getElementById('resultPrice').textContent = robot.p;
  goToStep(4);
  if(ttsEnabled) speakText('Robô recomendado: ' + robot.n + '. Preço: ' + robot.p);
}
function resetWizard() {
  wizardAnswers = {};
  wizardStep = 1;
  document.querySelectorAll('.wizard-option').forEach(o => {
    o.classList.remove('selected');
    o.setAttribute('aria-pressed','false');
  });
  goToStep(1);
}
function addToCartResult() {
  if(resultRobot) {
    const price = parseInt(resultRobot.p.replace(/\D/g,''));
    addToCart(resultRobot.n, resultRobot.e, price);
  }
}

// ===== CHAT (Simulated AI) =====
const aiResponses = [
  'Ótima pergunta! Com base nas nossas soluções, posso recomendar que você explore nossos robôs assistentes da linha ARIA. Eles utilizam IA generativa embutida e são perfeitos para ambientes domésticos. 🤖',
  'As próteses da linha BioArm usam sinais mioelétricos para controle natural. A tecnologia de feedback tátil permite que o usuário sinta temperatura e textura. Quer mais detalhes técnicos?',
  'Para drones agrícolas, o Agro MX-2 cobre até 10 hectares por hora com precisão centimétrica via GPS RTK. É a melhor opção custo-benefício do mercado!',
  'Nosso sistema de limpeza CleanBot Ultra X possui sucção de 8000Pa — 4x mais potente que aspiradores convencionais — e mapeamento LiDAR tridimensional. 🧹',
  'Para próteses pet, desenvolvemos biomateriais antialérgicos certificados. A PawTech suporta cães de até 60kg com adaptação automática ao tipo de marcha do animal.',
  'Posso te ajudar a configurar um orçamento personalizado! Basta me informar o modelo desejado e suas preferências técnicas. Nossa equipe responde em até 2 horas úteis.',
];
let aiIdx = 0;
function sendMessage() {
  const input = document.getElementById('chatInput');
  const msg = input.value.trim();
  if(!msg) return;
  appendMessage(msg, 'user');
  input.value = '';
  const typing = document.getElementById('typingIndicator');
  typing.classList.add('show');
  typing.setAttribute('aria-hidden','false');
  setTimeout(() => {
    typing.classList.remove('show');
    typing.setAttribute('aria-hidden','true');
    const response = aiResponses[aiIdx % aiResponses.length];
    aiIdx++;
    appendMessage(response, 'ai');
    if(ttsEnabled) speakText(response);
  }, 1200 + Math.random() * 800);
}
function appendMessage(text, role) {
  const area = document.getElementById('messagesArea');
  const typing = document.getElementById('typingIndicator');
  const div = document.createElement('div');
  div.className = 'msg ' + role;
  div.setAttribute('role','listitem');
  div.innerHTML = `
    <div class="msg-avatar" role="img" aria-label="${role === 'ai' ? 'Assistente IA' : 'Você'}">${role === 'ai' ? '🧠' : '👤'}</div>
    <div class="msg-bubble">${text}</div>`;
  area.insertBefore(div, typing);
  area.scrollTop = area.scrollHeight;
}
function newChat() {
  const area = document.getElementById('messagesArea');
  const typing = document.getElementById('typingIndicator');
  const msgs = area.querySelectorAll('.msg');
  msgs.forEach(m => m.remove());
  const intro = document.createElement('div');
  intro.className = 'msg ai';
  intro.setAttribute('role','listitem');
  intro.innerHTML = `<div class="msg-avatar" role="img" aria-label="Assistente IA">🧠</div><div class="msg-bubble msg-intro">Nova conversa iniciada! Como posso ajudar? 🤖</div>`;
  area.insertBefore(intro, typing);
  if(ttsEnabled) speakText('Nova conversa iniciada');
}

// ===== TOAST =====
let toastTimer;
function showToast(msg) {
  const toast = document.getElementById('toast');
  document.getElementById('toastMsg').textContent = msg;
  toast.classList.add('show');
  clearTimeout(toastTimer);
  toastTimer = setTimeout(() => toast.classList.remove('show'), 3000);
}

// ===== ACCESSIBILITY =====
function toggleA11yPanel() {
  const panel = document.getElementById('a11yPanel');
  const btn = document.getElementById('a11yMainBtn');
  const isOpen = panel.classList.toggle('open');
  btn.setAttribute('aria-expanded', isOpen);
  btn.classList.toggle('active', isOpen);
}
function toggleTTS() {
  ttsEnabled = !ttsEnabled;
  const toggle = document.getElementById('ttsToggle');
  toggle.classList.toggle('on', ttsEnabled);
  toggle.setAttribute('aria-checked', ttsEnabled);
  if(!ttsEnabled) { speechSynthesis.cancel(); document.getElementById('voiceIndicator').classList.remove('show'); }
  else speakText('Leitor de tela ativado');
}
function toggleHoverRead() {
  hoverReadEnabled = !hoverReadEnabled;
  const toggle = document.getElementById('hoverToggle');
  toggle.classList.toggle('on', hoverReadEnabled);
  toggle.setAttribute('aria-checked', hoverReadEnabled);
}
function changeLang() {
  currentLang = document.getElementById('langSelect').value;
  speakText('Idioma alterado');
}
function speakText(text) {
  if(!('speechSynthesis' in window)) return;
  speechSynthesis.cancel();
  const utter = new SpeechSynthesisUtterance(text);
  utter.lang = currentLang;
  utter.rate = 0.95;
  utter.pitch = 1;
  const indicator = document.getElementById('voiceIndicator');
  const voiceText = document.getElementById('voiceText');
  voiceText.textContent = text.length > 40 ? text.substring(0,40) + '...' : text;
  indicator.classList.add('show');
  utter.onend = () => indicator.classList.remove('show');
  utter.onerror = () => indicator.classList.remove('show');
  speechSynthesis.speak(utter);
}
function readCurrentPage() {
  const active = document.querySelector('.section.active');
  if(!active) return;
  const text = active.innerText.replace(/\s+/g,' ').trim().substring(0,500);
  speakText(text);
}
    
document.addEventListener('mouseover', function(e) {
  if(!hoverReadEnabled) return;
  const target = e.target.closest('[data-speak]');
  if(!target) return;
  const text = target.getAttribute('data-speak');
  if(text) speakText(text);
});

document.addEventListener('keydown', function(e) {
  if(e.key === 'Enter' || e.key === ' ') {
    if(e.target.classList.contains('wizard-option')) {
      e.preventDefault();
      e.target.click();
    }
  }
});

document.addEventListener('click', function(e) {
  const sb = document.getElementById('sidebar');
  const hb = document.getElementById('hamburger');
  if(window.innerWidth <= 900 && sb.classList.contains('open') && !sb.contains(e.target) && e.target !== hb) {
    closeSidebar();
  }
  const panel = document.getElementById('a11yPanel');
  const fab = document.querySelector('.a11y-fab');
  if(panel.classList.contains('open') && !fab.contains(e.target)) {
    panel.classList.remove('open');
    document.getElementById('a11yMainBtn').classList.remove('active');
    document.getElementById('a11yMainBtn').setAttribute('aria-expanded','false');
  }
});

// Init
renderProducts();
</script>
</body>
</html>