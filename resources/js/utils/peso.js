// Format an amount as Philippine pesos, e.g. ₱1,234.50
export default function peso(amount) {
    return `₱${(parseFloat(amount) || 0).toLocaleString("en-PH", {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2,
    })}`;
}
