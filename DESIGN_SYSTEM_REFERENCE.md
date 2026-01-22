# Enrollment Management System - Design System Reference Guide

## Quick Reference

This document provides quick access to the design system used throughout the Enrollment Management System.

---

## Color System

### Primary Colors
```
Primary Blue:      #2563eb  (Main action color)
Primary Hover:     #1d4ed8  (Darker for hover)
Primary Lighter:   #3b82f6  (Lighter accent)
```

### Semantic Colors
```
Success Green:     #10b981  (✓ Positive actions)
Danger Red:        #ef4444  (✗ Destructive actions)
Warning Amber:     #f59e0b  (⚠ Caution)
Info Cyan:         #06b6d4  (ℹ Information)
```

### Neutral Colors
```
Dark Slate:        #1e293b  (Headers, strong text)
Slate:             #64748b  (Secondary text)
Light Slate:       #94a3b8  (Muted text)
Background:        #ffffff  (Main background)
Surface:           #f8fafc  (Secondary surface)
Border:            #e2e8f0  (Light borders)
```

### Color Gradients
```
Primary Gradient:      135deg, #2563eb → #3b82f6
Secondary Gradient:    135deg, #64748b → #475569
Success Gradient:      135deg, #10b981 → #059669
Danger Gradient:       135deg, #ef4444 → #dc2626
Warning Gradient:      135deg, #f59e0b → #d97706
```

---

## Typography

### Font Stack
```css
font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
```

### Type Scale
```
Display/H1:    32px | 700 | -0.3px letter-spacing
Heading 2:     28px | 700 | -0.3px letter-spacing
Heading 3:     22px | 700 | -0.3px letter-spacing
Heading 4:     18px | 700 | -0.3px letter-spacing
Heading 5:     16px | 700 | -0.3px letter-spacing
Heading 6:     14px | 700 | -0.3px letter-spacing
Body/Regular:  14px | 500 | Normal spacing
Body/Small:    13px | 600 | Normal spacing
Label:         12px | 600 | 0.5px letter-spacing
Button:        14px | 700 | 0.3px letter-spacing
```

### Font Weights
```
Light:         300 (Unused)
Regular:       400 (Unused)
Medium:        500 (Body text)
Semi-bold:    600 (Labels, secondary headings)
Bold:         700 (Headings, buttons)
Extra-bold:   800 (Nav group labels)
```

---

## Spacing System

### Spacing Scale
```
2px     Extra-extra small
4px     Extra small (xs)
8px     Small (sm)
12px    Medium (md)
16px    Large (lg)
20px    Extra large (xl)
24px    Extra-extra large (2xl)
28px    Extra-extra-extra large (3xl)
32px    4xl
40px    5xl
```

### Component Spacing Examples
```
Button padding:           10px 20px
Input padding:            14px 16px
Card padding:             24px
Modal padding:            32px
Form padding:             32px
Page padding:             24px
```

---

## Sizing System

### Border Radius
```
Small:   4px      (sm) - Inputs, small buttons
Medium:  8px      (md) - Buttons, smaller cards
Large:   12px     (lg) - Cards, modals, containers
```

### Border Sizes
```
Thin:    1px      (Subtle borders)
Normal:  2px      (Input borders on focus)
Bold:    3px+     (Active indicators)
```

### Icon Sizes
```
Small:    16px    (Inline icons)
Medium:   18px    (Nav icons)
Large:    24px    (Card icons)
Extra:    32px    (Stat card icons)
Display:  40px    (Hero icons)
```

### Component Heights
```
Button:           44px (with padding)
Input:            48px (with padding)
Select:           48px (with padding)
Checkbox:         20px
Radio:            18px
```

---

## Shadow System

### Box Shadow Values
```
sm:  0 2px 8px rgba(0, 0, 0, 0.08)
md:  0 4px 12px rgba(0, 0, 0, 0.10)
lg:  0 8px 20px rgba(0, 0, 0, 0.15)
xl:  0 20px 60px rgba(0, 0, 0, 0.30)
```

### When to Use
```
sm:  Cards, input hover, small elevation
md:  Buttons, modals, standard elevation
lg:  Important modals, card hover
xl:  Maximum emphasis, large modals
```

---

## Animation System

### Duration Scale
```
Fast:      0.2s   (Feedback, hover effects)
Standard:  0.3s   (Normal transitions)
Slow:      0.5s   (Entrance animations)
Slower:    0.7s   (List staggered animations)
```

### Easing Functions
```
ease:                        Standard easing
cubic-bezier(0.4, 0, 0.2, 1) Custom smooth easing
linear:                      Constant speed
```

### Animation Keyframes
```
@fadeIn        - Opacity from 0 to 1
@slideInUp     - Translate Y from 10px to 0, opacity fade
@slideInLeft   - Translate X from -20px to 0, opacity fade
@slideInRight  - Translate X from 20px to 0, opacity fade
@scaleIn       - Scale from 0.95 to 1, with opacity
@pulse         - Continuous opacity pulse
@shimmer       - Loading skeleton animation
```

### Stagger Timing
```
Row 1: 0.05s delay
Row 2: 0.10s delay
Row 3: 0.15s delay
Row 4: 0.20s delay
Row 5: 0.25s delay
```

---

## Button Styles

### Primary Button
```css
.btn {
    padding: 11px 22px;
    background: linear-gradient(135deg, #2563eb 0%, #3b82f6 100%);
    box-shadow: 0 4px 12px rgba(37, 99, 235, 0.25);
    border-radius: 8px;
}
.btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(37, 99, 235, 0.4);
}
```

### Secondary Button
```css
.btn.secondary {
    background: linear-gradient(135deg, #64748b 0%, #475569 100%);
    box-shadow: 0 4px 12px rgba(100, 116, 139, 0.25);
}
```

### Ghost Button
```css
.btn.ghost {
    background: transparent;
    border: 2px solid var(--primary);
    color: var(--primary);
    box-shadow: none;
}
.btn.ghost:hover {
    background: var(--primary);
    color: white;
}
```

### Danger Button
```css
.btn.danger {
    background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
    box-shadow: 0 4px 12px rgba(239, 68, 68, 0.25);
}
```

### Success Button
```css
.btn.success {
    background: linear-gradient(135deg, #10b981 0%, #059669 100%);
    box-shadow: 0 4px 12px rgba(16, 185, 129, 0.25);
}
```

### Small Button
```css
.btn.sm {
    padding: 8px 14px;
    font-size: 13px;
}
```

---

## Form Elements

### Input Field
```css
input, textarea, select {
    padding: 14px 16px;
    border: 2px solid transparent;
    border-radius: 8px;
    background: var(--bg-tertiary);
    transition: all 0.3s ease;
}

input:focus {
    border-color: var(--primary);
    box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.15);
    background: #fff;
}
```

### Checkbox
```css
input[type="checkbox"] {
    width: 20px;
    height: 20px;
    accent-color: var(--primary);
    cursor: pointer;
}
input[type="checkbox"]:hover {
    transform: scale(1.1);
}
```

### File Input
```css
input[type="file"] {
    border: 2px dashed var(--primary);
    padding: 16px;
}
input[type="file"]:hover {
    background: #f0f4f8;
    box-shadow: 0 4px 12px rgba(37, 99, 235, 0.15);
}
```

---

## Card Components

### Stat Card
```css
.stat-card {
    padding: 24px;
    background: var(--bg-secondary);
    border: 1px solid var(--border-color);
    border-radius: 12px;
    box-shadow: var(--shadow-md);
    animation: slideInUp 0.6s ease backwards;
}
.stat-card:hover {
    transform: translateY(-6px);
    box-shadow: var(--shadow-lg);
    border-color: var(--primary);
}
```

### Info Card
```css
.info-card {
    background: var(--bg-secondary);
    border-radius: 12px;
    border: 1px solid var(--border-color);
    box-shadow: var(--shadow-md);
    overflow: hidden;
}
.info-card:hover {
    box-shadow: var(--shadow-lg);
    border-color: rgba(37, 99, 235, 0.3);
}
```

### Action Card
```css
.action-card {
    padding: 22px;
    background: var(--bg-secondary);
    border: 1px solid var(--border-color);
    border-radius: 12px;
    box-shadow: var(--shadow-md);
    transition: all 0.3s ease;
}
.action-card:hover {
    transform: translateY(-4px);
    box-shadow: var(--shadow-lg);
    border-color: rgba(37, 99, 235, 0.3);
}
```

---

## Table Styling

### Table Header
```css
thead {
    background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
}

th {
    padding: 16px 16px;
    font-weight: 700;
    font-size: 12px;
    color: #ffffff;
    text-transform: uppercase;
    letter-spacing: 0.6px;
    border-bottom: 2px solid rgba(255, 255, 255, 0.1);
}
```

### Table Body
```css
tbody tr {
    transition: all 0.2s ease;
    animation: slideInUp 0.5s ease backwards;
}

tbody tr:hover {
    background: linear-gradient(90deg, rgba(59, 130, 246, 0.08) 0%, rgba(6, 182, 212, 0.08) 100%);
    box-shadow: inset 0 1px 3px rgba(59, 130, 246, 0.1);
}

td {
    padding: 16px 16px;
    border-bottom: 1px solid var(--border-color);
    font-size: 14px;
    color: var(--text-secondary);
}
```

---

## Badge Styling

### Badge Variants
```css
.badge {
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.4px;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
}

.badge.primary {
    background: linear-gradient(135deg, #2563eb 0%, #3b82f6 100%);
    color: white;
}

.badge.success {
    background: linear-gradient(135deg, #10b981 0%, #059669 100%);
    color: white;
}

.badge.danger {
    background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
    color: white;
}
```

---

## Message/Alert System

### Success Message
```css
.message.success {
    padding: 16px 20px;
    background: linear-gradient(135deg, rgba(16, 185, 129, 0.12) 0%, rgba(16, 185, 129, 0.06) 100%);
    border-left: 5px solid var(--success);
    border-radius: 8px;
    color: #065f46;
    animation: slideInUp 0.4s ease;
}
```

### Error Message
```css
.message.error {
    padding: 16px 20px;
    background: linear-gradient(135deg, rgba(239, 68, 68, 0.12) 0%, rgba(239, 68, 68, 0.06) 100%);
    border-left: 5px solid var(--danger);
    border-radius: 8px;
    color: #7f1d1d;
    animation: slideInUp 0.4s ease;
}
```

---

## Navigation

### Nav Item
```css
.nav-item {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 11px 16px;
    margin: 3px 8px;
    border-radius: 4px;
    transition: all 0.2s ease;
}

.nav-item:hover {
    background: var(--sidebar-hover);
    color: white;
}

.nav-item.active {
    background: var(--sidebar-active);
    color: white;
    font-weight: 600;
}
```

### Nav Icon
```css
.nav-icon {
    font-size: 18px;
    width: 24px;
    text-align: center;
}

.nav-item:hover .nav-icon {
    transform: scale(1.1);
}
```

---

## Modal Styling

### Modal Backdrop
```css
.modal-backdrop {
    position: fixed;
    inset: 0;
    background: rgba(15, 23, 42, 0.7);
    backdrop-filter: blur(6px);
    z-index: 1200;
    display: flex;
    align-items: center;
    justify-content: center;
    animation: fadeIn 0.3s ease;
}
```

### Modal Dialog
```css
.modal {
    background: var(--bg-secondary);
    border-radius: 12px;
    padding: 32px;
    max-width: 450px;
    width: 90%;
    box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
    border: 1px solid var(--border-color);
    animation: scaleIn 0.3s ease;
}
```

---

## Accessibility

### Focus States
```css
button:focus-visible,
input:focus-visible,
select:focus-visible,
a:focus-visible {
    outline: 2px solid var(--primary);
    outline-offset: 2px;
}
```

### Color Contrast Minimums
```
Normal text:      4.5:1 (WCAG AA)
Large text:       3:1 (WCAG AA)
UI Components:    3:1 (WCAG AA)
```

### Screen Reader Only
```css
.sr-only {
    position: absolute;
    width: 1px;
    height: 1px;
    padding: 0;
    margin: -1px;
    overflow: hidden;
    clip: rect(0, 0, 0, 0);
    white-space: nowrap;
    border: 0;
}
```

---

## Responsive Breakpoints

### Media Query Breakpoints
```
Mobile:        0px   - 640px
Tablet:        640px - 1024px
Desktop:       1024px - 1280px
Large Desktop: 1280px+
```

### Touch-Friendly Sizing
```
Minimum tap target:  44px × 44px
Recommended:         48px × 48px
Spacing:            16px minimum
```

---

## Performance Best Practices

### CSS Optimization
- Use `transform` and `opacity` for animations
- Avoid `width`, `height`, `left`, `top` animations
- Leverage hardware acceleration with GPU compositing

### Animation Performance
```css
/* Fast - GPU accelerated */
transform: translateY(-2px);
opacity: 0.8;

/* Slow - Causes repaints */
top: -2px;
background-color: red;
```

### Efficient Selectors
```css
/* Good */
.btn:hover { }
.card-title { }

/* Avoid */
div.btn { }
body .container .btn { }
```

---

## CSS Variables Reference

### Color Variables
```css
--primary: #2563eb;
--secondary: #64748b;
--success: #10b981;
--danger: #ef4444;
--warning: #f59e0b;
--info: #06b6d4;
```

### Layout Variables
```css
--sidebar-width: 280px;
--sidebar-collapsed-width: 80px;
--radius-sm: 4px;
--radius-md: 8px;
--radius-lg: 12px;
```

### Shadow Variables
```css
--shadow-sm: 0 2px 8px rgba(0, 0, 0, 0.08);
--shadow-md: 0 4px 12px rgba(0, 0, 0, 0.10);
--shadow-lg: 0 8px 20px rgba(0, 0, 0, 0.15);
--shadow-xl: 0 20px 60px rgba(0, 0, 0, 0.30);
```

### Transition Variables
```css
--transition: all 0.3s ease;
--transition-fast: all 0.2s ease;
--transition-standard: all 0.3s ease;
```

---

## Usage Examples

### Button with Hover
```html
<button class="btn">Click Me</button>
```

### Input with Label
```html
<div class="form-row">
    <label>Email Address</label>
    <input type="email" placeholder="Enter email">
</div>
```

### Card Component
```html
<div class="stat-card">
    <div class="stat-icon">📊</div>
    <div class="stat-value">1,234</div>
    <div class="stat-label">Total Students</div>
</div>
```

### Message Alert
```html
<div class="message success">
    <i class="fas fa-check-circle"></i>
    Changes saved successfully!
</div>
```

### Badge
```html
<span class="badge primary">Active</span>
```

---

## Support & Maintenance

For questions or updates to the design system:
1. Reference this guide for current standards
2. Update CSS variables in `style.css`
3. Test changes across all components
4. Document any new patterns added

---

**Design System Version**: 1.0
**Last Updated**: January 2025
**Status**: Production Ready
