function openComplaint() {
    document.getElementById("complaintModal").classList.remove("hidden");
}

function closeComplaint() {
    document.getElementById("complaintModal").classList.add("hidden");
}

function showSolution() {
    let type = document.getElementById("complaintType").value;
    let box = document.getElementById("solutionBox");

    if (type === "electricity") {
        box.innerHTML = "⚡ Check power connection or contact electricity office.";
    }
    else if (type === "water") {
        box.innerHTML = "🚰 Check pipeline or report water issue.";
    }
    else if (type === "internet") {
        box.innerHTML = "🌐 Restart router or contact ISP support.";
    }
    else if (type === "road") {
        box.innerHTML = "🛣 Report to municipality for repair.";
    }
    else {
        box.innerHTML = "Solution will appear here...";
    }
}