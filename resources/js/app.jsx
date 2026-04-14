// import './bootstrap';
import React from 'react'
import Pos from "./components/Pos";
import Purchase from './components/Purchase/Purchase';
import PurchaseEdit from './components/Purchase/PurchaseEdit';
import NotificationBell from './components/NotificationBell';
import { createRoot } from 'react-dom/client';

// Main App Component
function App() {
  return (
    <div style={{ width: '100%', height: '100vh', display: 'flex', flexDirection: 'column', overflow: 'hidden', backgroundColor: '#f3f4f6' }}>
      <Pos />
    </div>
  );
}

// Mount the main app to #app element
const appElement = document.getElementById("app");
if (appElement) {
    const root = createRoot(appElement);
    root.render(<App />);
}

// Check for the 'cart' element and render the 'cart' component using createRoot
if (document.getElementById("cart")) {
    const cartRoot = createRoot(document.getElementById("cart"));
    cartRoot.render(<Pos />);
}

// Check for the 'purchase' element and render the 'Purchase' component using createRoot
const purchaseElement = document.getElementById("purchase");
if (purchaseElement) {
    const purchaseRoot = createRoot(purchaseElement);
    purchaseRoot.render(<Purchase />);
}

// Check for the 'purchase-edit' element and render the 'PurchaseEdit' component using createRoot
const purchaseEditElement = document.getElementById("purchase-edit");
if (purchaseEditElement) {
    console.log("✅ Found purchase-edit element:", purchaseEditElement);
    const purchaseEditRoot = createRoot(purchaseEditElement);
    purchaseEditRoot.render(<PurchaseEdit />);
    console.log("✅ PurchaseEdit component rendered");
}

// Check for the 'notification-bell-mount' element and render the NotificationBell component
const notificationBellElement = document.getElementById("notification-bell-mount");
if (notificationBellElement) {
    const notificationBellRoot = createRoot(notificationBellElement);
    notificationBellRoot.render(<NotificationBell />);
}

