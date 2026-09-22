import { Nav, NavItem, NavLink } from "reactstrap";
import { FaHome, FaChartBar, FaCog } from "react-icons/fa";

export default function Sidebar() {
  return (
    <div className="bg-light vh-100 p-3 shadow-sm" style={{ width: "220px" }}>
      <h5 className="text-center mb-4">Menu</h5>
      <Nav vertical>
        <NavItem>
          <NavLink href="#" className="d-flex align-items-center gap-2">
            <FaHome /> Home
          </NavLink>
        </NavItem>
        <NavItem>
          <NavLink href="#" className="d-flex align-items-center gap-2">
            <FaChartBar /> Reports
          </NavLink>
        </NavItem>
        <NavItem>
          <NavLink href="#" className="d-flex align-items-center gap-2">
            <FaCog /> Settings
          </NavLink>
        </NavItem>
      </Nav>
    </div>
  );
}
