<%@ page session="true" contentType="text/html; charset=UTF-8" %>
<%@ taglib uri="http://www.tonbeller.com/jpivot" prefix="jp" %>
<%@ taglib prefix="c" uri="http://java.sun.com/jstl/core" %>


<jp:mondrianQuery
  id="query01"
  jdbcDriver="com.mysql.cj.jdbc.Driver"
  jdbcUrl="jdbc:mysql://localhost/fpdwo?user=root&password="
  catalogUri="/WEB-INF/queries/fpdwo.xml"
>
SELECT
{
  [Measures].[Average Delivery Days],
  [Measures].[Total Delivery Days],
  [Measures].[Total Sales],
  [Measures].[Total Orders],
  [Measures].[Rata-rata Biaya Pengiriman],
  [Measures].[Total Biaya Pengiriman],
  [Measures].[Jumlah Transaksi Pengiriman]
} ON COLUMNS,

NON EMPTY
CrossJoin(
  ORDER(
    [ShipMethod].[ShipMethod].Members,
    [Measures].[Average Delivery Days],
    BASC
  ),
  [Time].[Time].[Year].Members
) ON ROWS

FROM [ShippingPerformanceCube]


</jp:mondrianQuery>


<c:set var="title01" scope="session">Shipping Performance Analysis</c:set>

<jp:table id="tableShip" query="query01" />

