<?php
session_start();
?>
<!doctype html>
<html>

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;500;600;700;800;900&display=swap">

  <style type="text/tailwindcss">

    /* @custom-variant dark (&:is(.dark *)); */
:root {
  /* Updated to use custom hex colors for village theme */
  --background: #faf8f3;
  --foreground: #1a1a1a;
  --card: #ffffff;
  --card-foreground: #1a1a1a;
  --popover: #ffffff;
  --popover-foreground: #1a1a1a;
  --primary: #2d5016;
  --primary-foreground: #faf8f3;
  --secondary: #f5f1e8;
  --secondary-foreground: #2d5016;
  --muted: #e8e4d9;
  --muted-foreground: #6b6b6b;
  --accent: #4a7c2c;
  --accent-foreground: #faf8f3;
  --destructive: #d32f2f;
  --destructive-foreground: #ffffff;
  --border: #e8e4d9;
  --input: #f5f1e8;
  --ring: #4a7c2c;
  --chart-1: #4a7c2c;
  --chart-2: #6b9d3d;
  --chart-3: #8dbe4f;
  --chart-4: #afd961;
  --chart-5: #d1f073;
  --radius: 0.625rem;
  --sidebar: #faf8f3;
  --sidebar-foreground: #1a1a1a;
  --sidebar-primary: #2d5016;
  --sidebar-primary-foreground: #faf8f3;
  --sidebar-accent: #f5f1e8;
  --sidebar-accent-foreground: #2d5016;
  --sidebar-border: #e8e4d9;
  --sidebar-ring: #4a7c2c;
}

.dark {
  --background: #0f1419;
  --foreground: #f5f1e8;
  --card: #1a1f26;
  --card-foreground: #f5f1e8;
  --popover: #1a1f26;
  --popover-foreground: #f5f1e8;
  --primary: #8dbe4f;
  --primary-foreground: #0f1419;
  --secondary: #2a3038;
  --secondary-foreground: #8dbe4f;
  --muted: #3a4450;
  --muted-foreground: #b0b0b0;
  --accent: #afd961;
  --accent-foreground: #0f1419;
  --destructive: #ff6b6b;
  --destructive-foreground: #0f1419;
  --border: #2a3038;
  --input: #2a3038;
  --ring: #8dbe4f;
  --chart-1: #8dbe4f;
  --chart-2: #afd961;
  --chart-3: #d1f073;
  --chart-4: #6b9d3d;
  --chart-5: #4a7c2c;
  --sidebar: #1a1f26;
  --sidebar-foreground: #f5f1e8;
  --sidebar-primary: #8dbe4f;
  --sidebar-primary-foreground: #0f1419;
  --sidebar-accent: #2a3038;
  --sidebar-accent-foreground: #8dbe4f;
  --sidebar-border: #2a3038;
  --sidebar-ring: #8dbe4f;
}

@theme inline {
  --font-sans: "Poppins", "Geist Fallback";
  --font-mono: "Poppins", "Geist Mono Fallback";
  --color-background: var(--background);
  --color-foreground: var(--foreground);
  --color-card: var(--card);
  --color-card-foreground: var(--card-foreground);
  --color-popover: var(--popover);
  --color-popover-foreground: var(--popover-foreground);
  --color-primary: var(--primary);
  --color-primary-foreground: var(--primary-foreground);
  --color-secondary: var(--secondary);
  --color-secondary-foreground: var(--secondary-foreground);
  --color-muted: var(--muted);
  --color-muted-foreground: var(--muted-foreground);
  --color-accent: var(--accent);
  --color-accent-foreground: var(--accent-foreground);
  --color-destructive: var(--destructive);
  --color-destructive-foreground: var(--destructive-foreground);
  --color-border: var(--border);
  --color-input: var(--input);
  --color-ring: var(--ring);
  --color-chart-1: var(--chart-1);
  --color-chart-2: var(--chart-2);
  --color-chart-3: var(--chart-3);
  --color-chart-4: var(--chart-4);
  --color-chart-5: var(--chart-5);
  --radius-sm: calc(var(--radius) - 4px);
  --radius-md: calc(var(--radius) - 2px);
  --radius-lg: var(--radius);
  --radius-xl: calc(var(--radius) + 4px);
  --color-sidebar: var(--sidebar);
  --color-sidebar-foreground: var(--sidebar-foreground);
  --color-sidebar-primary: var(--sidebar-primary);
  --color-sidebar-primary-foreground: var(--sidebar-primary-foreground);
  --color-sidebar-accent: var(--sidebar-accent);
  --color-sidebar-accent-foreground: var(--sidebar-accent-foreground);
  --color-sidebar-border: var(--sidebar-border);
  --color-sidebar-ring: var(--sidebar-ring);
}

@layer base {
  * {
    @apply border-border outline-ring/50 scroll-smooth;
  }
  body {
    @apply bg-background text-foreground;
  }
}

@layer components {
    /* Alert Animation */
    @keyframes slideInRight {
      from {
        transform: translateX(400px);
        opacity: 0;
      }
      to {
        transform: translateX(0);
        opacity: 1;
      }
    }

    @keyframes slideOutRight {
      from {
        transform: translateX(0);
        opacity: 1;
      }
      to {
        transform: translateX(400px);
        opacity: 0;
      }
    }

    .alert-notification {
      animation: slideInRight 0.3s ease-out;
    }

    .alert-notification.hiding {
      animation: slideOutRight 0.3s ease-out forwards;
    }
  }
    </style>
</head>

<body>
  <div id="alertContainer"></div>
  <script>
    // Alert System - Tailwind Version (Responsive)
    function showAlert(type, title, message, duration = 4000) {
      const container = document.getElementById('alertContainer');

      const icons = {
        success: '✓',
        error: '✕',
        warning: '⚠'
      };

      const colorClasses = {
        success: {
          border: 'border-l-emerald-500',
          icon: 'text-emerald-500'
        },
        error: {
          border: 'border-l-red-600',
          icon: 'text-red-600'
        },
        warning: {
          border: 'border-l-amber-500',
          icon: 'text-amber-500'
        }
      };

      const alert = document.createElement('div');
      alert.className = `alert-notification fixed top-5 right-5 left-5 md:left-auto md:min-w-[280px] md:max-w-[360px] border-2 border-foreground ${colorClasses[type].border} bg-background  z-[9999] flex items-center gap-2 md:gap-3 px-3 md:px-4 py-2.5`;

      alert.innerHTML = `
            <div class="flex items-center justify-center flex-shrink-0 w-7 h-7 text-lg md:text-xl font-bold ${colorClasses[type].icon}">
                ${icons[type]}
            </div>
            <div class="flex-1 min-w-0">
                <div class="text-xs md:text-sm font-bold uppercase tracking-wide text-foreground mb-0.5 md:mb-1">
                    ${title}
                </div>
                <div class="text-[11px] md:text-xs text-muted-foreground font-medium leading-relaxed">
                    ${message}
                </div>
            </div>
            <button onclick="closeAlert(this)" class="flex items-center justify-center flex-shrink-0 w-6 h-6 text-xl font-bold transition-all text-muted-foreground hover:text-foreground hover:scale-110">
                ×
            </button>
        `;

      container.appendChild(alert);

      // Auto close
      setTimeout(() => {
        closeAlert(alert.querySelector('button'));
      }, duration);
    }

    function closeAlert(button) {
      const alert = button.closest('.alert-notification');
      alert.classList.add('hiding');
      setTimeout(() => {
        alert.remove();
      }, 300);
    }

    // Check for session messages
    <?php if (isset($_SESSION['alert'])): ?>
      showAlert(
        '<?= $_SESSION['alert']['type'] ?>',
        '<?= $_SESSION['alert']['title'] ?>',
        '<?= addslashes($_SESSION['alert']['message']) ?>'
      );
      <?php unset($_SESSION['alert']); ?>
    <?php endif; ?>
  </script>